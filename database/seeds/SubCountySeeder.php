<?php

namespace Database\Seeders;

use App\Models\County;
use App\Models\SubCounty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SubCountySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = Storage::disk('local')->get('ugandan_districts.json');
        if (!$file) {
            $json_path = resource_path('json-files/ugandan_districts.json');
            if (File::exists($json_path)) {
                $file = File::get($json_path);
            }
        }

        if ($file) {
            $counties = County::get();
            foreach ($counties as $county) {
                $sub_counties_from_file = json_decode($file, true)[$county->district->name][$county->name];
                foreach ($sub_counties_from_file as $sub => $value) {
                    unset($value);
                    SubCounty::firstOrCreate(['name' => Str::upper($sub), 'county_id' => $county->id]);
                }
            }
        }
    }
}
