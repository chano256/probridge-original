<?php

use App\Models\Country;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string("name", 100);
            $table->string("code", 10);
            $table->string("time_zone", 100);
            $table->timestamps();
        });

        $countries = [
            ['name' => 'Uganda', 'code' => '256', 'time_zone' => 'Africa/Kampala'],
            ['name' => 'Kenya', 'code' => '254', 'time_zone' => 'Africa/Nairobi'],
            ['name' => 'Tanzania', 'code' => '255', 'time_zone' => 'Africa/Dar_es_salaam'],
            ['name' => 'Rwanda', 'code' => '250', 'time_zone' => 'Africa/Kigali'],
            ['name' => 'South Sudan', 'code' => '211', 'time_zone' => 'Africa/Juba'],
            ['name' => 'Burundi', 'code' => '257', 'time_zone' => 'Africa/Bujumbura'],
            ['name' => 'Democratic Republic of the Congo', 'code' => '243', 'time_zone' => 'Africa/Kinshasa'],
        ];

        foreach ($countries as $c) {
            Country::firstOrCreate($c);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
