<?php
namespace Database\Seeders;

use App\Models\Test;
use Illuminate\Database\Seeder;

/**
 * Groups existing single-module practice tests into jumpinto-style
 * "series → set" structure so the practice home can render each set
 * as one card listing all four modules.
 */
class TestSeriesSeeder extends Seeder
{
    public function run(): void
    {
        $series = 'IELTS Academic 2026';

        // Set 1 (Test 1) — one of each module
        $set1 = [
            'Practice Reading Test 1 — The Science of Sleep',
            'Practice Listening Test 1 — Campus & Travel',
            'Practice Writing Test 1 — Academic',
            'Practice Speaking Test 1 — Hometown & Technology',
        ];
        foreach ($set1 as $title) {
            Test::where('title', $title)->update(['series' => $series, 'set_number' => 1]);
        }

        // Set 2 (Test 2) — reading drill if present
        Test::where('title', 'Reading Practice Drill')
            ->update(['series' => $series, 'set_number' => 2]);
    }
}
