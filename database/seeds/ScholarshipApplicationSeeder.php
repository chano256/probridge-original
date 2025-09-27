<?php

namespace Database\Seeders;

use App\Models\ScholarshipApplication;
use Illuminate\Database\Seeder;

class ScholarshipApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ScholarshipApplication::factory()->count(3)->create();
    }
}
