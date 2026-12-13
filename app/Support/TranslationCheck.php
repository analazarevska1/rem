<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

class TranslationCheck
{
    /** @return list<string> */
    public function problems(): array
    {
        $keys = [];
        foreach (['mk', 'en'] as $locale) {
            $keys[$locale] = Arr::dot(require lang_path("{$locale}/app.php"));
        }

        $problems = [];
        foreach (array_keys(array_diff_key($keys['en'], $keys['mk'])) as $k) {
            $problems[] = "Missing in mk: app.{$k}";
        }
        foreach (array_keys(array_diff_key($keys['mk'], $keys['en'])) as $k) {
            $problems[] = "Missing in en: app.{$k}";
        }

        // Every literal translation key in code or views must exist. Keys built at run time
        // (followed by a "." concatenation) are covered by the test that renders every page.
        foreach ([app_path(), resource_path('views'), database_path('seeders')] as $dir) {
            foreach (File::allFiles($dir) as $file) {
                preg_match_all("/(?<!config\\()['\"]app\\.([a-z0-9_.]*[a-z0-9_])['\"](?!\\s*\\.)/", $file->getContents(), $found);
                foreach ($found[1] as $k) {
                    if (! array_key_exists($k, $keys['en']) && ! array_key_exists($k, $keys['mk'])) {
                        $problems[] = "Used in {$file->getRelativePathname()} but not defined: app.{$k}";
                    }
                }
            }
        }

        return array_values(array_unique($problems));
    }
}
