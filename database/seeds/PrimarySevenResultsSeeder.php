<?php

namespace Database\Seeders;

use App\Models\PrimarySevenResults;
use Illuminate\Database\Seeder;

class PrimarySevenResultsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PrimarySevenResults::factory()->create();
    }
}
