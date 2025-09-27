<?php

namespace Database\Seeders;

use App\Models\Parish;
use App\Models\SubCounty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ParishSeeder extends Seeder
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
            $subcounties = SubCounty::get();
            DB::beginTransaction();
            foreach ($subcounties as $subcounty) {
                $parishes_from_file = json_decode($file, true)[$subcounty->county->district->name][$subcounty->county->name][$subcounty->name];
                
                foreach ($parishes_from_file as $parish => $value) {
                    unset($value);
                    Parish::firstOrCreate(['name' => Str::upper($parish), 'sub_county_id' => $subcounty->id]);
                }
            }
            DB::commit();
        }
    }
}
