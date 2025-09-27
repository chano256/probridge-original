<?php

namespace Database\Seeders;

use App\Models\OauthClient;
use Illuminate\Database\Seeder;

class PassportKeySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OauthClient::firstOrCreate(
            ['id' => '9d8445cd-a418-40ab-b3b6-c7bb625ff0c9'],
            [
                'name' => 'Probridge Personal Access Client',
                'secret' => 'g9eZxOlXtpFFSka9snYAU24j4otck76VR3BTPCf2',
                'redirect' => 'http://localhost',
                'personal_access_client' => 1,
                'password_client' => 0,
                'revoked' => 0
            ]
        );

        OauthClient::firstOrCreate(
            ['id' => '9d8445cd-a93e-4d5e-bf08-839ca26d3707'],
            [
                'name' => 'Probridge Password Grant Client',
                'secret' => 'F2iEwbMSuEakRZnbQLXyb4I8hBs2mslspkTE4WFY',
                'redirect' => 'http://localhost',
                'personal_access_client' => 0,
                'password_client' => 1,
                'revoked' => 0
            ]
        );
    }
}
