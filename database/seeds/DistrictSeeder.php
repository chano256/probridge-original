<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\District;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DistrictSeeder extends Seeder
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
            $country = Country::whereName('Uganda')->first();
            if ($country) {
                DB::beginTransaction();

                $districts = json_decode($file, true);
                foreach ($districts as $district => $value) {
                    unset($value);
                    District::firstOrCreate(['name' => Str::upper($district), 'country_id' => $country->id]);
                }

                DB::commit();
            }
        }
    }
}
