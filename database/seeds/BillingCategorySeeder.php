<?php

namespace Database\Seeders;

use App\Models\BillingCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BillingCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cats = ['Communications', 'Documents', 'Performance Metrics', 'Application Fees'];

        foreach ($cats as $cat) {
            BillingCategory::firstOrCreate(['name'=> $cat]);
        }
    }
}
