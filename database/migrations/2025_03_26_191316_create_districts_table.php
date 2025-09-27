<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->unsignedBigInteger('country_id');

            $table->foreign('country_id')->references('id')->on('countries')->cascadeOnDelete();
        });

        Schema::create('counties', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->unsignedBigInteger('district_id');

            $table->foreign('district_id')->references('id')->on('districts')->cascadeOnDelete();
        });

        Schema::create('sub_counties', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->unsignedBigInteger('county_id');

            $table->foreign('county_id')->references('id')->on('counties')->cascadeOnDelete();
        });

        Schema::create('parishes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->unsignedBigInteger('sub_county_id');

            $table->foreign('sub_county_id')->references('id')->on('sub_counties')->cascadeOnDelete();
        });

        Schema::create('villages', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->unsignedBigInteger('parish_id');

            $table->foreign('parish_id')->references('id')->on('parishes')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('villages');
        Schema::dropIfExists('parishes');
        Schema::dropIfExists('sub_counties');
        Schema::dropIfExists('counties');
        Schema::dropIfExists('districts');
    }
};