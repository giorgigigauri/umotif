<?php

namespace Database\Seeders;

use App\Models\Screening;
use Illuminate\Database\Seeder;

class ScreeningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 random screenings
        Screening::factory()->count(20)->create();

        // Create 10 specifically for Cohort A
        Screening::factory()->cohortA()->count(10)->create();

        // Create 10 specifically for Cohort B
        Screening::factory()->cohortB()->count(10)->create();

        // Create 5 ineligible participants
        Screening::factory()->ineligible()->count(5)->create();
    }
}
