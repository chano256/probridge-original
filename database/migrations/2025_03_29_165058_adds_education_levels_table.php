<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('education_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        DB::table('education_levels')->insert([
            ['name' => 'Certificate'],
            ['name' => 'Diploma'],
            ['name' => 'Bachelors Degree'],
            ['name' => 'Post Graduate'],
            ['name' => 'PhD'],
            ['name' => 'Masters'],
            ['name' => 'Under graduate']
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education_levels');
    }
};
