<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            ['name' => 'Uganda', 'code' => '256', 'time_zone' => 'Africa/Kampala'],
            ['name' => 'Kenya', 'code' => '254', 'time_zone' => 'Africa/Nairobi'],
            ['name' => 'Tanzania', 'code' => '255', 'time_zone' => 'Africa/Dar_es_salaam'],
            ['name' => 'Rwanda', 'code' => '250', 'time_zone' => 'Africa/Kigali'],
            ['name' => 'South Sudan', 'code' => '211', 'time_zone' => 'Africa/Juba'],
            ['name' => 'Burundi', 'code' => '257', 'time_zone' => 'Africa/Bujumbura'],
            ['name' => 'Malawi', 'code' => '265', 'time_zone' => 'Africa/Blantyre'],
            ['name' => 'Mozambique', 'code' => '258', 'time_zone' => 'Africa/Maputo'],
            ['name' => 'Zambia', 'code' => '260', 'time_zone' => 'Africa/Lusaka'],
            ['name' => 'Zimbabwe', 'code' => '263', 'time_zone' => 'Africa/Harare'],
            ['name' => 'Namibia', 'code' => '264', 'time_zone' => 'Africa/Windhoek'],
            ['name' => 'South Africa', 'code' => '27', 'time_zone' => 'Africa/Johannesburg'],
            ['name' => 'Botswana', 'code' => '267', 'time_zone' => 'Africa/Gaborone'],
            ['name' => 'Lesotho', 'code' => '266', 'time_zone' => 'Africa/Maseru'],
        ];

        foreach ($countries as $c) {
            Country::firstOrCreate($c);
        }
    }
}
