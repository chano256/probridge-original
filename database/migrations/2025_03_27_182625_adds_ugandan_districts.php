<?php

use App\Models\Country;
use App\Models\District;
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
