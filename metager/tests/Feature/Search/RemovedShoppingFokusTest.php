<?php

namespace Tests\Feature\Search;

use Tests\Concerns\FakesSearchEngines;
use Tests\TestCase;

/**
 * The `produkte` fokus is gone: Serper's `/shopping`, its only engine, stopped
 * returning links to shops. Bookmarks and links to it are still around, and
 * have to lead to a web search rather than to an error or the engine settings.
 */
class RemovedShoppingFokusTest extends TestCase
{
    use FakesSearchEngines;

    protected function tearDown(): void
    {
        $this->forgetSearchUserClaims();
        parent::tearDown();
    }

    public function testAnOldShoppingLinkSearchesTheWeb(): void
    {
        $this->actingAsSearchUser();
        $fetcher = $this->fakeEngineResponses([
            "serper_web" => $this->engineFixture("serper-web.json"),
        ]);

        $response = $this->get("/meta/meta.ger3?eingabe=kaffeemaschine&focus=produkte&out=json");

        $response->assertOk();
        $this->assertNotEmpty($response->json("results"));

        $asked = array_column($fetcher->missions(), "name");
        $this->assertContains("serper_web", $asked);
        $this->assertNotContains("serper_shopping", $asked);
    }

    public function testTheSettingsSchemaNoLongerOffersIt(): void
    {
        $foki = array_column($this->get("/meta/settings/schema?lang=de")->assertOk()->json("foki"), "fokus");

        $this->assertContains("web", $foki);
        $this->assertNotContains("produkte", $foki);
    }

    public function testTheStartPageNoLongerLinksToIt(): void
    {
        $this->get("/de-DE")->assertOk()->assertDontSee("focus=produkte", false);
    }
}
