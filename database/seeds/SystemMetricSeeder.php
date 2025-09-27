<?php

namespace Database\Seeders;

use App\Models\SystemMetric;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemMetricSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemMetric::factory()->count(10)->create();
    }
}
