<?php

namespace app\Models\parserSkripte;

/**
 * OURRS' research corpus, `owires`: the pages of universities, institutes and
 * repositories in the Open Web Index. Same endpoint, key and response as
 * [Ourrs]; what differs is below.
 *
 *   - **German and English only**, although the corpus has more. A fokus is
 *     offered in every language one of its engines supports, whether that
 *     engine is on or not, so a third language would offer Science to people
 *     for whom BASE does not work and this engine is still off.
 *   - **No market filter**, for the same reason: BASE has none, so choosing a
 *     market would switch BASE off.
 */
class OurrsScience extends Ourrs
{
    public const LANGUAGES = [
        "de" => "de",
        "en" => "en",
    ];

    const CONFIG_OVERLOAD = [
        'ourrs_science' => [
            ...parent::CONFIG_OVERLOAD['ourrs'],
            'get-parameter' => [
                ...parent::CONFIG_OVERLOAD['ourrs']['get-parameter'],
                'corpus' => 'owires',
            ],
            'lang' => [
                'parameter' => 'languages',
                'languages' => self::LANGUAGES,
                'regions' => [],
            ],
            // The web search's key works for this corpus as well.
            'secrets-from' => 'ourrs',
            'infos' => [
                ...parent::CONFIG_OVERLOAD['ourrs']['infos'],
                'index_size' => '~ 330 Millionen',
            ],
        ],
    ];
}
