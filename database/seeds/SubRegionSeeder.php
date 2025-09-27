<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SubRegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sub_region = [
            ['name' => 'Karamoja', 'district_id' => 1]
        ];

        foreach ($sub_region as $sr) {
            // SubRegion::firstOrCreate($sr);
        }
    }
}
