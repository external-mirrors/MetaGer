<?php

namespace Tests\Feature;

use App\Models\Configuration\SettingsSchema;
use Illuminate\Support\Facades\Lang;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Every label the settings schema names has to resolve to a translation.
 *
 * The schema holds translation keys, not text, so a missing key does not fail:
 * it renders as the key itself. The quotes setting showed "settings.zitate.on"
 * that way after Weblate's cleanup hook removed its keys from lang/de. The hook
 * deletes every key the source language (en) does not have, and the setting
 * only exists in German, so its keys were never in lang/en. A key used only by
 * a German setting therefore still has to exist in lang/en.
 */
class SettingsLabelsTest extends TestCase
{
    public static function locales(): array
    {
        return ['de' => ['de-DE'], 'en' => ['en-GB']];
    }

    #[Test]
    #[DataProvider('locales')]
    public function the_settings_page_shows_no_untranslated_label(string $locale): void
    {
        $html = $this->get("/{$locale}/meta/settings?focus=web")->assertOk()->getContent();

        $this->assertDoesNotMatchRegularExpression('/>\s*settings\.[A-Za-z_.]+/', $html);
    }

    #[Test]
    public function the_quotes_setting_is_labelled_in_german(): void
    {
        $this->get('/de-DE/meta/settings?focus=web')
            ->assertOk()
            ->assertSee('Zufällige Zitate auf der Ergebnisseite anzeigen');
    }

    #[Test]
    public function the_german_settings_page_reads_correctly(): void
    {
        $this->get('/de-DE/meta/settings?focus=web')
            ->assertOk()
            ->assertSee('Farbschema')
            ->assertSee('Diese Einstellungen gelten für alle Fokusse und Unterseiten.')
            ->assertSee('Mit einem Klick auf den Namen können Sie sie ein- oder ausschalten.')
            ->assertSee('als Startseite oder Lesezeichen einrichten können, um Ihre aktuell gesetzten Einstellungen wiederherzustellen.')
            ->assertDontSee('gesetzen');
    }

    #[Test]
    public function the_tiles_setting_explains_what_tiles_are(): void
    {
        $this->get('/de-DE/meta/settings?focus=web')
            ->assertOk()
            ->assertSeeInOrder([
                'Zeige Kacheln auf der Startseite',
                'Kacheln sind die Verknüpfungen unter dem Suchfeld der Startseite',
            ]);
    }

    #[Test]
    public function every_schema_label_exists_in_the_source_language(): void
    {
        // German, because that is the locale that adds the quotes setting.
        LaravelLocalization::setLocale('de-DE');
        app()->setLocale('de-DE');

        $keys = [];
        foreach (SettingsSchema::globalSettings() as $setting) {
            foreach (['label', 'description'] as $field) {
                if (isset($setting[$field])) {
                    $keys[] = $setting[$field];
                }
            }
            foreach ($setting['values'] ?? [] as $option) {
                if ($option['translate']) {
                    $keys[] = $option['label'];
                }
            }
        }

        $this->assertContains('settings.zitate.label', $keys, 'the German schema should carry the quotes setting');
        foreach (array_unique($keys) as $key) {
            $this->assertTrue(Lang::hasForLocale($key, 'en'), "lang/en is missing {$key}");
            $this->assertTrue(Lang::hasForLocale($key, 'de'), "lang/de is missing {$key}");
        }
    }
}
