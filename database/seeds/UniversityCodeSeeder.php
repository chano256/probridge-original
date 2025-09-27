<?php

namespace Database\Seeders;

use App\Models\UniversityCode;
use Illuminate\Database\Seeder;

class UniversityCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            "KYU" => "Kyambogo University",
            "MUK"=> "Makerere University",
            "MUBS" => "Makerere University Business School",
            "UCU" => "Uganda Christian University",
            "KIU" => "Kampala International University",
            "PROBRIDGE" => "Probridge University"
        ];

        foreach ($data as $dt => $index) {
            UniversityCode::firstOrCreate(['short_code' => $dt], ['full_name' => $index]);    
        }
    }
}
