<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\FakesSearchEngines;
use Tests\TestCase;

/**
 * The settings page marks what the visitor changed.
 *
 * The result page's settings button carries a count of the visitor's own
 * settings for the focus being searched (MetaGer::getSavedSettingCount): global
 * settings, engine toggles, filters and the blacklist. The settings page marks
 * each of those, so the number can be traced back to its rows.
 */
class SettingsChangedMarkersTest extends TestCase
{
    use FakesSearchEngines;

    /** One global setting, one engine, one filter, one blacklist. */
    private const FOUR_SETTINGS = [
        'tips' => 'off',
        'web_engine_mojeek' => 'off',
        'web_setting_f' => 'w',
        'web_blpage' => 'blocked.test',
    ];

    protected function tearDown(): void
    {
        $this->forgetSearchUserClaims();
        parent::tearDown();
    }

    private function settingsPage(array $cookies = []): string
    {
        foreach ($cookies as $name => $value) {
            $this->withUnencryptedCookie($name, $value);
        }
        return $this->get('/de-DE/meta/settings?focus=web')->assertOk()->getContent();
    }

    #[Test]
    public function marks_nothing_and_explains_nothing_by_default(): void
    {
        $html = $this->settingsPage();

        $this->assertStringNotContainsString('data-changed=', $html);
        $this->assertStringNotContainsString('Von Ihnen geänderte Einstellungen', $html);
    }

    #[Test]
    public function marks_a_changed_global_setting_and_only_that_one(): void
    {
        $html = $this->settingsPage(['tips' => 'off']);

        $this->assertStringContainsString('data-changed="tips"', $html);
        $this->assertStringNotContainsString('data-changed="tiles_startpage"', $html);
        $this->assertStringContainsString('Von Ihnen geänderte Einstellungen', $html);
    }

    #[Test]
    public function marks_a_changed_suggestion_setting(): void
    {
        $html = $this->settingsPage(['suggestion_provider' => 'off']);

        $this->assertStringContainsString('data-changed="suggestion_provider"', $html);
    }

    #[Test]
    public function marks_an_engine_the_visitor_switched(): void
    {
        $this->actingAsSearchUser();
        $html = $this->settingsPage(['web_engine_mojeek' => 'off']);

        $this->assertStringContainsString('data-changed="engine:mojeek"', $html);
        $this->assertStringNotContainsString('data-changed="engine:brave"', $html);
    }

    #[Test]
    public function marks_a_switched_engine_that_needs_a_key(): void
    {
        // Without a key every engine is locked; the badge counts it anyway.
        $html = $this->settingsPage(['web_engine_mojeek' => 'off']);

        $this->assertStringContainsString('data-changed="engine:mojeek"', $html);
    }

    #[Test]
    public function marks_a_filter_the_visitor_set(): void
    {
        $html = $this->settingsPage(['web_setting_f' => 'w']);

        $this->assertStringContainsString('data-changed="filter:f"', $html);
    }

    #[Test]
    public function marks_the_blacklist_once_it_has_entries(): void
    {
        $html = $this->settingsPage(['web_blpage' => 'blocked.test']);

        $this->assertStringContainsString('data-changed="blacklist"', $html);
    }

    // The next two read the same four settings, one page each: a second
    // request in one test finds the first one's SearchSettings singleton.

    #[Test]
    public function the_result_page_counts_four_settings(): void
    {
        $this->actingAsSearchUser();
        $this->fakeEngineResponses(['brave' => $this->engineFixture('brave-web.json')]);
        foreach (self::FOUR_SETTINGS as $name => $value) {
            $this->withUnencryptedCookie($name, $value);
        }

        $this->get('/de-DE/meta/meta.ger3?eingabe=kaffee&focus=web')
            ->assertOk()
            ->assertSee('<span class="settings-count" title="4 eigene Einstellungen">4</span>', false);
    }

    #[Test]
    public function the_result_page_names_a_single_setting_in_the_singular(): void
    {
        $this->actingAsSearchUser();
        $this->fakeEngineResponses(['brave' => $this->engineFixture('brave-web.json')]);
        $this->withUnencryptedCookie('tips', 'off');

        $this->get('/de-DE/meta/meta.ger3?eingabe=kaffee&focus=web')
            ->assertOk()
            ->assertSee('<span class="settings-count" title="1 eigene Einstellung">1</span>', false);
    }

    #[Test]
    public function the_settings_page_marks_the_same_four(): void
    {
        $this->actingAsSearchUser();

        $this->assertSame(4, substr_count($this->settingsPage(self::FOUR_SETTINGS), 'data-changed='));
    }
}
