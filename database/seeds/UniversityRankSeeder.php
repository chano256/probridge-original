<?php

namespace Database\Seeders;

use App\Models\UniversityCode;
use App\Models\UniversityRank;
use Illuminate\Database\Seeder;

class UniversityRankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $codes = UniversityCode::get();
       
        foreach ($codes as $dt) {
            UniversityRank::firstOrCreate(['code' => $dt->id], ['rank' => fake()->numberBetween(10,50)]);    
        }
    }
}
