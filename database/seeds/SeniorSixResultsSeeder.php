<?php

namespace Database\Seeders;

use App\Models\SeniorSixResults;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeniorSixResultsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SeniorSixResults::factory()->create();
    }
}
