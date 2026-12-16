<?php

namespace app\Models\parserSkripte;

use App\Models\Result;
use App\Models\Searchengine;
use App\Models\SearchengineConfiguration;
use Carbon\Carbon;
use Log;

/**
 * OURRS, the University of Passau's search over the Open Web Index. The spec is
 * at https://ourrs.eu/api/public/openapi (rendered at /developers). It leaves
 * things out, so what follows was measured against the API on 2026-12-16.
 *
 * What shapes this class:
 *
 *   - **A JSON body, with lists in it.** `languages` takes two-letter codes and
 *     filters strictly. Configuration maps can only hold strings, so a list is
 *     written `nb,no,nn` there and split in [applySettings].
 *   - **Languages, no regions.** Every market of a language asks for the same
 *     thing. Japanese, Korean and Chinese return nothing at all, so those
 *     markets leave OURRS out.
 *   - **`site:` goes into `hosts`.** In the query, `(site:a OR site:b)`
 *     searches only one of the two, and `-site:` is read as ordinary words.
 *     See [moveOperatorsOutOfTheQuery].
 *   - **No date filter.** `published_after` exists, but no document has a
 *     publication date, so it returns nothing. The only date there is says
 *     when a page was crawled, which is not shown as the result's date either.
 *   - **No safesearch.** A search that asks for it leaves OURRS out.
 *   - **Paging ends at offset 390** for ten results per page; anything higher
 *     is an error, however large `total_count` is.
 *   - **`latency_mode: adaptive`** answers within about a second, from the
 *     sources that were ready. `complete` waits for all and took up to 3.3 s.
 */
class Ourrs extends Searchengine
{
    /** Results per page. */
    public const PAGE_SIZE = 10;

    /** The highest `offset` OURRS serves at [PAGE_SIZE], as it reports in `max_offset`. */
    public const MAX_OFFSET = 390;

    /** MetaGer language -> OURRS `languages`, comma-separated. */
    public const LANGUAGES = [
        "ca" => "ca",
        "da" => "da",
        "de" => "de",
        "en" => "en",
        "es" => "es",
        "fi" => "fi",
        "fr" => "fr",
        "it" => "it",
        "nl" => "nl",
        "no" => "nb,no,nn",
        "pl" => "pl",
        "pt" => "pt",
        "ru" => "ru",
        "sv" => "sv",
        "tr" => "tr",
    ];

    const CONFIG_OVERLOAD = [
        'ourrs' => [
            'host' => 'ourrs.eu',
            'path' => '/api/public/v1/search',
            'port' => 443,
            'method' => 'post_json',
            'query-parameter' => 'query',
            'input-encoding' => 'utf8',
            'output-encoding' => 'utf8',
            'get-parameter' => [
                'corpus' => 'owi',
                'limit' => self::PAGE_SIZE,
                'offset' => 0,
                'latency_mode' => 'adaptive',
                'dedup' => true,
                // `medium` and `full` add the whole text of every page.
                'result_fields' => 'short',
            ],
            'lang' => [
                'parameter' => 'languages',
                'languages' => self::LANGUAGES,
                'regions' => [],
            ],
            // The API key comes from config/sumas.json as an
            // `Authorization: Bearer …` request header. Keys expire after at
            // most 180 days.
            'request-header' => [
                'Accept' => 'application/json',
            ],
            // Below the other opt-in engines (Polias 1.0, Staan 1.1). Informational
            // queries are answered well, navigational ones are not: "tagesschau"
            // and "ikea öffnungszeiten" had one fitting result in the first five.
            'engine-boost' => 0.8,
            'cache-duration' => -1,
            'disabled' => false,
            'filter-opt-in' => false,
            'cost' => 0.2,
            'infos' => [
                'homepage' => 'https://ourrs.eu/',
                'index_name' => 'Open Web Index',
                'display_name' => 'OURRS',
                'founded' => null,
                'headquarter' => 'Innstraße 43, 94032 Passau, Deutschland',
                'operator' => 'Universität Passau, Lehrstuhl für Data Science',
                'index_size' => '~ 1,4 Milliarden',
            ],
        ],
    ];

    public function __construct($name, SearchengineConfiguration $configuration)
    {
        parent::__construct($name, $configuration);

        $this->configuration->disabledByDefault = true;
    }

    public function applySettings()
    {
        parent::applySettings();

        $parameters = $this->configuration->getParameter;
        if (is_string($parameters->languages ?? null)) {
            $parameters->languages = explode(",", $parameters->languages);
        }
        $this->moveOperatorsOutOfTheQuery();
    }

    /**
     * Turn MetaGer's site operators into `hosts` and `exclude_hosts`.
     *
     * Both fields include subdomains. That is what `site:` and
     * `-site:*.example.org` mean, but `-site:example.org` hides that one host
     * only. So that one, like `-url:`, is just taken out of the query, and
     * MetaGer drops the results itself as it does for every engine.
     */
    private function moveOperatorsOutOfTheQuery(): void
    {
        $parameters = $this->configuration->getParameter;
        $query = $parameters->query;

        $excluded = [];
        $query = preg_replace_callback('/(?<!\S)-(site|url):(\S+)/i', function (array $match) use (&$excluded) {
            if (strtolower($match[1]) === "site" && str_starts_with($match[2], "*.")) {
                $excluded[] = substr($match[2], 2);
            }
            return "";
        }, $query);

        $hosts = [];
        $query = preg_replace_callback(
            '/(?<!\S)(?:\(site:[^\s()]+(?:\s+OR\s+site:[^\s()]+)*\)|site:\S+)/i',
            function (array $match) use (&$hosts) {
                preg_match_all('/site:([^\s()]+)/i', $match[0], $sites);
                array_push($hosts, ...$sites[1]);
                return "";
            },
            $query,
        );

        if ($hosts !== []) {
            $parameters->hosts = array_values(array_unique($hosts));
        }
        if ($excluded !== []) {
            $parameters->exclude_hosts = array_values(array_unique($excluded));
        }

        // Never empty: MetaGer sends a query of nothing but operators back to
        // the start page (MetaGerSearch).
        $parameters->query = trim(preg_replace('/\s+/u', ' ', $query));
    }

    public function loadResults($resultstring)
    {
        $page = $this->page($resultstring);
        if ($page === null) {
            return;
        }

        try {
            foreach ($page->hits as $hit) {
                if (empty($hit->url) || empty($hit->title)) {
                    continue;
                }

                $additionalInformation = [];
                $date = $this->parseDate($hit->published_date ?? null);
                if ($date !== null) {
                    $additionalInformation["date"] = $date;
                }

                $this->counter++;
                $this->results[] = new Result(
                    $this->configuration->engineBoost,
                    $this->plainText($hit->title),
                    $hit->url,
                    $hit->url,
                    $this->description($hit),
                    $this->configuration->infos->displayName,
                    $this->configuration->infos->homepage,
                    $this->counter,
                    $additionalInformation
                );
            }
        } catch (\Exception $e) {
            Log::error("A problem occurred parsing results from $this->name:");
            Log::error($e->getMessage());
        }
    }

    /**
     * The next page, if there is one.
     *
     * A short page is not the last one here: deduplication takes results out
     * of a page after it was cut. An empty page is.
     */
    public function getNext(\App\MetaGer $metager, $result)
    {
        $page = $this->page($result);
        if ($page === null || $page->hits === []) {
            return;
        }

        $offset = (int) ($this->configuration->getParameter->offset ?? 0) + self::PAGE_SIZE;
        if ($offset > min(self::MAX_OFFSET, (int) ($page->max_offset ?? self::MAX_OFFSET))) {
            return;
        }
        if ($offset >= (int) ($page->total_count ?? 0)) {
            return;
        }

        /** @var SearchengineConfiguration $newConfiguration */
        $newConfiguration = unserialize(serialize($this->configuration));
        $newConfiguration->getParameter->offset = $offset;
        $this->next = new static($this->name, $newConfiguration);
    }

    /** The part of the response holding `hits`, or null when there is none. */
    private function page(string $body): ?object
    {
        $page = json_decode($body)->data ?? null;
        if (!is_object($page) || !is_array($page->hits ?? null)) {
            return null;
        }
        return $page;
    }

    /**
     * The page's own description where it has one (four in five do), otherwise
     * the passages that match the query. Those start with whatever the page
     * starts with, which is often its navigation.
     */
    private function description(object $hit): string
    {
        $description = $this->plainText($hit->description_snippet ?? "");

        return $description !== "" ? $description : $this->plainText($hit->content_snippet ?? "");
    }

    /**
     * Snippets mark matches with `<hi>` and gaps with `<sep />`, and can carry
     * the page's own markup and entities.
     */
    private function plainText(string $text): string
    {
        $text = preg_replace('#<sep\s*/?>#i', ' … ', $text);
        $text = preg_replace('#</?hi>#i', '', $text);
        $text = preg_replace('#<(?:br|/?p)\b[^>]*>#i', ' ', $text);
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5);
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);

        // A gap before the first passage or after the last one says nothing.
        return preg_replace('/^(?:… ?)+|(?: ?…)+$/u', '', $text) ?? $text;
    }

    private function parseDate($value): ?Carbon
    {
        if (!is_string($value) || $value === "") {
            return null;
        }
        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
