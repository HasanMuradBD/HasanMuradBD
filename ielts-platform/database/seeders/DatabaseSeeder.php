<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MicroSkillSeeder::class,
            DiagnosticTestSeeder::class,
            PracticeReadingTestSeeder::class,
            PracticeListeningTestSeeder::class,
            PracticeWritingTestSeeder::class,
            PracticeSpeakingTestSeeder::class,
            TestSeriesSeeder::class,
            DailyTipSeeder::class,
        ]);
    }
}
