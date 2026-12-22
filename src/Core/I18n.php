<?php

namespace App\Core;

class I18n
{
    private static ?string $currentLocale = null;
    private static array $translations = [];
    private static array $availableLocales = ['fr' => 'Français', 'en' => 'English'];

    public static function init(?string $locale = null): void
    {
        if ($locale === null) {
            $locale = $_SESSION['locale'] ?? 'fr';
        }

        $locale = self::normalizeLocale($locale);
        $_SESSION['locale'] = $locale;
        self::$currentLocale = $locale;
        self::loadTranslations($locale);
    }

    public static function getCurrentLocale(): string
    {
        return self::$currentLocale ?? 'fr';
    }

    public static function getAvailableLocales(): array
    {
        return self::$availableLocales;
    }

    public static function setLocale(string $locale): void
    {
        $locale = self::normalizeLocale($locale);
        if (array_key_exists($locale, self::$availableLocales)) {
            $_SESSION['locale'] = $locale;
            self::$currentLocale = $locale;
            self::loadTranslations($locale);
        }
    }

    private static function normalizeLocale(string $locale): string
    {
        $locale = strtolower(trim($locale));
        // Map common variants
        $map = [
            'fr' => 'fr', 'fr_fr' => 'fr', 'french' => 'fr', 'français' => 'fr', 'francais' => 'fr',
            'en' => 'en', 'en_us' => 'en', 'en_gb' => 'en', 'english' => 'en', 'anglais' => 'en',
        ];
        return $map[$locale] ?? 'fr';
    }

    private static function loadTranslations(string $locale): void
    {
        $file = __DIR__ . "/../../lang/{$locale}.php";
        if (is_file($file)) {
            self::$translations = require $file;
        } else {
            self::$translations = [];
        }
    }

    public static function t(string $key, array $params = []): string
    {
        if (self::$currentLocale === null) {
            self::init();
        }

        $translation = self::$translations[$key] ?? $key;

        // Replace parameters like {name}, {count}, etc.
        if ($params) {
            foreach ($params as $param => $value) {
                $translation = str_replace('{' . $param . '}', $value, $translation);
            }
        }

        return $translation;
    }

    public static function has(string $key): bool
    {
        if (self::$currentLocale === null) {
            self::init();
        }
        return isset(self::$translations[$key]);
    }

    // Helper for pluralization (simple version)
    public static function tc(string $keySingular, string $keyPlural, int $count, array $params = []): string
    {
        $key = $count === 1 ? $keySingular : $keyPlural;
        $params['count'] = $count;
        return self::t($key, $params);
    }
}

// Global helper function for templates
function __t(string $key, array $params = []): string
{
    return \App\Core\I18n::t($key, $params);
}