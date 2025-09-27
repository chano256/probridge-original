<?php

namespace Database\Seeders;

use App\Models\County;
use App\Models\District;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CountySeeder extends Seeder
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
            $districts = District::get();
            DB::beginTransaction();
            foreach ($districts as $district) {
                $county_details_from_file = json_decode($file, true)[$district->name];
                foreach ($county_details_from_file as $county => $value) {
                    unset($value);
                    County::firstOrCreate(['name' => Str::upper($county), 'district_id' => $district->id]);
                }   
            }
               
            DB::commit();
        }
    }
}
