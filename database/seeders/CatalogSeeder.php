<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;

/** Invented demo data. Safe to run again: rows are matched by key / slug. */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['rental', 'Property for rental and resale', 'Имоти за издавање и препродажба', 18.4],
            ['renovation', 'Property to renovate', 'Имоти за реновирање', 28.6],
            ['equities', 'Equities', 'Акции', 11.2],
            ['business', 'Businesses', 'Бизниси', 22.1],
            ['construction', 'Construction', 'Градежништво', 31.5],
            ['furnishing', 'Furnishing and renting apartments', 'Опремување и издавање станови', 24.8],
        ];
        $ids = [];
        foreach ($categories as $i => [$key, $en, $mk, $return]) {
            $ids[$key] = Category::updateOrCreate(['key' => $key], ['name_en' => $en, 'name_mk' => $mk, 'historical_return' => $return, 'sort' => $i])->id;
        }

        $projects = require __DIR__.'/data/projects.php';
        foreach ($projects as [$slug, $category, $name, $locEn, $locMk, $invested, $target, $progress, $status, $hasBefore, $hasExtra, $en, $mk]) {
            Project::updateOrCreate(['slug' => $slug], [
                'category_id' => $ids[$category],
                'name' => $name,
                'location_en' => $locEn,
                'location_mk' => $locMk,
                'invested' => $invested * 100,
                'target_value' => $target * 100,
                'target_return' => round(($target / $invested - 1) * 100, 1),
                'progress' => $progress,
                'status' => $status,
                'image' => "{$slug}.jpg",
                'before_image' => $hasBefore ? "{$slug}-before.jpg" : null,
                'gallery' => $hasExtra ? ["{$slug}-2.jpg"] : null,
                'description_en' => $en,
                'description_mk' => $mk,
            ]);
        }
    }
}
