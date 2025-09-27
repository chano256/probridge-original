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
        Schema::table('agents', function (Blueprint $table) {
            $table->string("religious_affiliation")->nullable();
            $table->string("speciality")->nullable();
            $table->year("year_of_establishment")->nullable();
            $table->text("about")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->string("religious_affiliation")->nullable();
            $table->string("speciality")->nullable();
            $table->year("year_of_establishment")->nullable();
            $table->text("about")->nullable();
        });
    }
};
