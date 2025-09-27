<?php

use App\Models\Country;
use App\Models\District;
use App\Models\Parish;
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
            $parishes = Parish::get();
            DB::beginTransaction();
            foreach ($parishes as $parish) {
                $villages_from_file = json_decode(
                    $file, 
                    true
                )[$parish->subcounty->county->district->name][$parish->subcounty->county->name][$parish->subcounty->name][$parish->name];
                
                foreach ($villages_from_file as $village => $value) {
                    unset($value);
                    Village::firstOrCreate(['name' => Str::upper($village), 'parish_id' => $parish->id]);
                }
            }
            DB::commit();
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
