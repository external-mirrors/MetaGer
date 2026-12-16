<?php

namespace Tests\Feature\Search;

use app\Models\parserSkripte\Ourrs;
use App\Models\Configuration\SearchEngineRegistry;
use App\Models\Configuration\Searchengines;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\FakesSearchEngines;
use Tests\TestCase;

/**
 * OURRS, the University of Passau's search over the Open Web Index: what
 * MetaGer asks it for and what it reads back, on the web (`ourrs`) and in the
 * research corpus (`ourrs_science`).
 *
 * Both are disabled by default, so searches here opt in. What the API does
 * with a request was measured on 2026-12-16; see the class.
 */
class OurrsEngineTest extends TestCase
{
    use FakesSearchEngines;

    protected function tearDown(): void
    {
        $this->forgetSearchUserClaims();
        parent::tearDown();
    }

    /** @return array<string, mixed>|null the mission queued for $engine, if any */
    private function mission(string $path, string $engine = "ourrs"): ?array
    {
        $this->actingAsSearchUser();
        $fetcher = $this->fakeEngineResponses([]);

        // Redirects are followed because en-US is hidden from the URL.
        $this->followingRedirects()->get($path);

        foreach ($fetcher->missions() as $mission) {
            if ($mission["name"] === $engine) {
                return $mission;
            }
        }

        return null;
    }

    /** @return array<string, mixed>|null the JSON body of a German web search with OURRS on */
    private function bodyFor(string $query, string $parameters = "", string $locale = "de-DE"): ?array
    {
        $mission = $this->mission("/$locale/meta/meta.ger3?eingabe=" . urlencode($query) . "&ourrs=on$parameters");

        return $mission === null ? null : $this->body($mission);
    }

    /** @return array<string, mixed> */
    private function body(array $mission): array
    {
        return json_decode($mission["curlopts"][CURLOPT_POSTFIELDS], true);
    }

    private function engine(): Ourrs
    {
        return ((array) app(Searchengines::class)->sumas)["ourrs"];
    }

    /** @param array<string, mixed> $data replaces entries of the fixture's `data` */
    private function fixtureWith(array $data): string
    {
        $fixture = json_decode($this->engineFixture("ourrs-web.json"), true);
        $fixture["data"] = array_merge($fixture["data"], $data);
        return json_encode($fixture);
    }

    private function searchAnsweredWith(string $body, string $parameters = ""): void
    {
        $this->actingAsSearchUser();
        $this->fakeEngineResponses(["ourrs" => $body]);
        $this->get("/de-DE/meta/meta.ger3?eingabe=kaffee&ourrs=on$parameters");
    }

    public function testItIsOffUntilTheUserTurnsItOn(): void
    {
        $this->assertNull($this->mission("/de-DE/meta/meta.ger3?eingabe=kaffee"));
    }

    public function testTheRequestIsAJsonPost(): void
    {
        $mission = $this->mission("/de-DE/meta/meta.ger3?eingabe=kaffee&ourrs=on");

        $this->assertNotNull($mission, "An opted-in search queued no OURRS request.");
        $this->assertSame("https://ourrs.eu/api/public/v1/search", $mission["url"]);
        $this->assertTrue($mission["curlopts"][CURLOPT_POST]);
        $this->assertSame("application/json", $mission["headers"]["Content-Type"]);
        // The API checks types: "10" or {"0": "de"} is a 400.
        $this->assertEquals([
            "query" => "kaffee",
            "corpus" => "owi",
            "limit" => 10,
            "offset" => 0,
            "latency_mode" => "adaptive",
            "languages" => ["de"],
            "dedup" => true,
            "result_fields" => "short",
        ], $this->body($mission));
        $this->assertStringContainsString('"languages":["de"]', $mission["curlopts"][CURLOPT_POSTFIELDS]);
        $this->assertStringContainsString('"limit":10,"offset":0', $mission["curlopts"][CURLOPT_POSTFIELDS]);
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function locales(): array
    {
        return [
            "ca-ES" => ["ca-ES", "ca"],
            "da-DK" => ["da-DK", "da"],
            "de-AT" => ["de-AT", "de"],
            "de-CH" => ["de-CH", "de"],
            "en-GB" => ["en-GB", "en"],
            "en-US" => ["en-US", "en"],
            "es-MX" => ["es-MX", "es"],
            "fi-FI" => ["fi-FI", "fi"],
            "fr-CA" => ["fr-CA", "fr"],
            "it-IT" => ["it-IT", "it"],
            "nl-NL" => ["nl-NL", "nl"],
            "pl-PL" => ["pl-PL", "pl"],
            "pt-BR" => ["pt-BR", "pt"],
            "sv-SE" => ["sv-SE", "sv"],
        ];
    }

    #[DataProvider("locales")]
    public function testEachLocaleSearchesItsLanguage(string $locale, string $language): void
    {
        $this->assertSame([$language], $this->bodyFor("kaffee", locale: $locale)["languages"] ?? null);
    }

    public function testAChosenMarketOverridesTheLocale(): void
    {
        $this->assertSame(["fr"], $this->bodyFor("kaffee", "&m=fr_FR")["languages"] ?? null);
    }

    /** Norwegian pages are tagged Bokmål, Nynorsk or just Norwegian. */
    public function testTheNorwegianMarketAsksForAllThreeLanguageCodes(): void
    {
        $this->assertSame(["nb", "no", "nn"], $this->bodyFor("kaffe", "&m=no_NO")["languages"] ?? null);
    }

    /** The index returned nothing for Japanese, Korean and Chinese. */
    public function testAMarketWithoutPagesLeavesItOut(): void
    {
        $this->assertNull($this->bodyFor("kaffee", "&m=ja_JP"));
    }

    /**
     * The market filter and the locale map live in different files; a market
     * must ask for the language its locale asks for.
     */
    public function testTheMarketFilterMatchesTheLanguageMap(): void
    {
        $filters = json_decode(file_get_contents(config_path("filters.json")), true);
        $language = $filters["parameter-filter"]["language"];
        $filter = $language["sumas"]["ourrs"];

        $expected = [];
        foreach (array_keys($language["values"]) as $market) {
            $code = substr($market, 0, 2);
            if (isset(Ourrs::LANGUAGES[$code])) {
                $expected[$market] = Ourrs::LANGUAGES[$code];
            }
        }
        $this->assertSame("languages", $filter["get-parameter"]);
        $this->assertEquals($expected, $filter["values"]);
    }

    /** @return array<string, array{0: string, 1: string, 2: ?list<string>, 3: ?list<string>}> typed, query, hosts, exclude_hosts */
    public static function siteOperators(): array
    {
        return [
            "one site" => ["kaffee site:example.org", "kaffee", ["example.org"], null],
            "several sites" => ["kaffee (site:example.org OR site:beispiel.de)", "kaffee", ["example.org", "beispiel.de"], null],
            "a domain excluded" => ["kaffee -site:*.example.org", "kaffee", null, ["example.org"]],
            // `exclude_hosts` would hide the subdomains too.
            "a host excluded" => ["kaffee -site:example.org", "kaffee", null, null],
            "an address excluded" => ["kaffee -url:login", "kaffee", null, null],
            // Understood by OURRS itself.
            "phrase and stopword" => ['"grüner kaffee" -tee', '"grüner kaffee" -tee', null, null],
            "site inside a word" => ["website:x kaffee", "website:x kaffee", null, null],
        ];
    }

    #[DataProvider("siteOperators")]
    public function testOperators(string $typed, string $query, ?array $hosts, ?array $excluded): void
    {
        $body = $this->bodyFor($typed);

        $this->assertNotNull($body, "OURRS was left out.");
        $this->assertSame($query, $body["query"]);
        $this->assertSame($hosts, $body["hosts"] ?? null);
        $this->assertSame($excluded, $body["exclude_hosts"] ?? null);
    }

    /** `published_after` returns nothing: no document has a publication date. */
    public function testADateFilterLeavesItOut(): void
    {
        $this->assertNull($this->bodyFor("kaffee", "&f=w"));
    }

    /** OURRS has no safesearch, so it only runs where none is asked for. */
    public function testSafesearchLeavesItOut(): void
    {
        $this->assertNull($this->bodyFor("kaffee", "&s=s"));
    }

    public function testSafesearchOffKeepsIt(): void
    {
        $this->assertNotNull($this->bodyFor("kaffee", "&s=o"));
    }

    public function testResultsAreReadFromTheResponse(): void
    {
        $this->actingAsSearchUser();
        $this->fakeEngineResponses(["ourrs" => $this->engineFixture("ourrs-web.json")]);

        $response = $this->get("/de-DE/meta/meta.ger3?eingabe=kaffee&focus=web&ourrs=on&out=json");
        $response->assertOk();
        $results = collect($response->json("results"))
            ->filter(fn(array $r) => in_array("OURRS", array_column($r["engines"], "name"), true))
            ->keyBy("link");

        $this->assertCount(9, $results, "Nine of the ten fixture results have a URL; the tenth must be dropped.");

        $described = $results["https://example.org/kaffee"];
        $this->assertSame("Kaffee: Die Lehre vom Latte Macchiato", $described["title"]);
        $this->assertSame("Wenn Ihnen beim Kaffee der Klatsch ausgeht. Ein Schnellkurs.", $described["description"]);
        $this->assertNull($described["date"], "The crawl date was shown as the page's date.");

        $this->assertSame(
            "das komplexeste Getränk, das wir zu uns nehmen\", sagt die Forschung & mehr. … Beim Rösten entstehen Aromen.",
            html_entity_decode($results["https://beispiel.de/roesten"]["description"]),
            "A page without a description shows the passages that match.",
        );
        $this->assertStringContainsString("2026-10-20", $results["https://nachrichten.example.de/preise"]["date"]);
    }

    /** @return array<string, array{0: string}> */
    public static function unusableAnswers(): array
    {
        return [
            "error" => ['{"error":"upstream_error","message":"Search backend error"}'],
            "no hits" => ['{"ok":true,"data":{"total_count":0}}'],
            "not JSON" => ["<html>Bad Gateway</html>"],
        ];
    }

    #[DataProvider("unusableAnswers")]
    public function testAnUnusableAnswerIsNoResults(string $body): void
    {
        $this->searchAnsweredWith($body);

        $this->assertSame([], $this->engine()->results);
        $this->assertNull($this->engine()->next ?? null);
    }

    public function testTheNextPageKeepsTheSearch(): void
    {
        $this->searchAnsweredWith($this->engineFixture("ourrs-web.json"), "&m=fr_FR&site=example.org");

        $next = $this->engine()->next;
        $this->assertNotNull($next);
        $this->assertSame(10, $next->configuration->getParameter->offset);
        $this->assertSame(["fr"], $next->configuration->getParameter->languages);
        $this->assertSame(["example.org"], $next->configuration->getParameter->hosts);
    }

    /** Deduplication shortens pages, so only an empty page or the total ends the search. */
    public function testAShortPageIsNotTheLastOne(): void
    {
        $hits = json_decode($this->engineFixture("ourrs-web.json"), true)["data"]["hits"];
        $this->searchAnsweredWith($this->fixtureWith(["hits" => array_slice($hits, 0, 7)]));

        $this->assertNotNull($this->engine()->next ?? null);
    }

    /** @return array<string, array{0: array<string, mixed>}> */
    public static function lastPages(): array
    {
        return [
            "the total is reached" => [["total_count" => 10]],
            "an empty page" => [["hits" => []]],
            "the deepest page" => [["max_offset" => 0]],
        ];
    }

    #[DataProvider("lastPages")]
    public function testTheLastPageHasNoNextOne(array $data): void
    {
        $this->searchAnsweredWith($this->fixtureWith($data));

        $this->assertNull($this->engine()->next ?? null);
    }

    /** OURRS answers offset 400 with an error, whatever the total. */
    public function testThereIsNoPagePastTheMaximumOffset(): void
    {
        $this->searchAnsweredWith($this->engineFixture("ourrs-web.json"));

        $engine = $this->engine();
        $engine->configuration->getParameter->offset = Ourrs::MAX_OFFSET;
        unset($engine->next);
        $engine->getNext(app(\App\MetaGer::class), $this->fixtureWith(["max_offset" => 1000]));

        $this->assertNull($engine->next ?? null);
    }

    public function testScienceSearchesTheResearchCorpusWithTheSameKey(): void
    {
        $mission = $this->mission("/de-DE/meta/meta.ger3?eingabe=photosynthese&focus=science&ourrs_science=on", "ourrs_science");

        $this->assertNotNull($mission);
        $this->assertSame("owires", $this->body($mission)["corpus"]);
        $this->assertSame(["de"], $this->body($mission)["languages"]);

        $sumas = app(SearchEngineRegistry::class)->sumas;
        $this->assertSame("ourrs", $sumas->ourrs_science->{"secrets-from"});
        // assertTrue, not assertSame: a failure must not print the key.
        $this->assertTrue(
            ($mission["headers"]["Authorization"] ?? null) === ($sumas->ourrs->{"request-header"}->Authorization ?? null),
            "The science request does not carry the `ourrs` entry's Authorization header.",
        );
    }

    public function testScienceIsOffUntilTheUserTurnsItOn(): void
    {
        $this->assertNull($this->mission("/de-DE/meta/meta.ger3?eingabe=photosynthese&focus=science", "ourrs_science"));
    }

    /**
     * BASE has no market filter. If this engine brought one into the fokus,
     * choosing a market would switch BASE off.
     */
    public function testScienceGetsNoMarketFilter(): void
    {
        $this->actingAsSearchUser();
        $fetcher = $this->fakeEngineResponses([]);
        $this->get("/de-DE/meta/meta.ger3?eingabe=photosynthese&focus=science&m=en_US");

        $this->assertContains("BASE", $fetcher->queuedEngines());
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function engines(): array
    {
        return [
            "web" => ["web", "ourrs"],
            "science" => ["science", "ourrs_science"],
        ];
    }

    #[DataProvider("engines")]
    public function testTurningItOnAddsPointTwoTokenToTheSearch(string $focus, string $engine): void
    {
        $this->actingAsSearchUser();
        $this->fakeEngineResponses([]);

        $this->get("/de-DE/meta/meta.ger3?eingabe=kaffee&focus=$focus");
        $without = app(Searchengines::class)->getRawSearchCost();

        $this->forgetRequestScopedServices();
        $this->get("/de-DE/meta/meta.ger3?eingabe=kaffee&focus=$focus&$engine=on");
        $with = app(Searchengines::class)->getRawSearchCost();

        $this->assertEqualsWithDelta(0.2, $with - $without, 0.0001);
    }
}
