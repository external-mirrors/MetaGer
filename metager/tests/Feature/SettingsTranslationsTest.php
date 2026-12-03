<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;

/**
 * The settings page has every string in every language.
 *
 * A key missing from a locale falls back to English on a German or French
 * settings page, so every lang/<locale>/settings.php must have every key
 * lang/en/settings.php has.
 *
 * A plain TestCase for the reason {@see AccountTranslationsTest} gives:
 * comparing arrays of strings needs no application.
 */
class SettingsTranslationsTest extends TestCase
{
    public function test_every_locale_has_every_settings_key(): void
    {
        $expected = array_keys($this->flatten($this->load('en')));
        $missing = [];

        foreach ($this->locales() as $locale) {
            foreach (array_diff($expected, array_keys($this->flatten($this->load($locale)))) as $key) {
                $missing[] = "$locale is missing settings.$key";
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_every_locale_keeps_the_count_in_the_badge_tooltip(): void
    {
        foreach ($this->locales() as $locale) {
            foreach (explode('|', $this->load($locale)['changed']['count']) as $form) {
                $this->assertStringContainsString(':count', $form, "$locale: settings.changed.count");
            }
        }
    }

    /** Every language folder; the regional ones are symlinks to these. */
    private function locales(): array
    {
        $locales = [];
        foreach (glob(dirname(__DIR__, 2) . '/lang/*/settings.php') as $file) {
            $dir = dirname($file);
            if (!is_link($dir)) {
                $locales[] = basename($dir);
            }
        }
        return $locales;
    }

    private function load(string $locale): array
    {
        return require dirname(__DIR__, 2) . "/lang/$locale/settings.php";
    }

    private function flatten(array $array, string $prefix = ''): array
    {
        $flat = [];
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $flat += $this->flatten($value, "$prefix$key.");
            } else {
                $flat["$prefix$key"] = $value;
            }
        }
        return $flat;
    }
}
