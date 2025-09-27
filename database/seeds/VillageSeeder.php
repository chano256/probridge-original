<?php

namespace Database\Seeders;

use App\Models\Parish;
use App\Models\Village;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VillageSeeder extends Seeder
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
}
