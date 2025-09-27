<?php

namespace Database\Seeders;

use App\Models\SeniorFourResults;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeniorFourResultsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SeniorFourResults::factory()->create();
    }
}
