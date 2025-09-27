<?php

use App\Models\Country;
use App\Models\County;
use App\Models\District;
use App\Models\Parish;
use App\Models\SubCounty;
use App\Models\Village;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $country = Country::whereName('Uganda')->first();
        if ($country) {
            District::whereCountryId($country->id)->delete();
        }
    }
};
