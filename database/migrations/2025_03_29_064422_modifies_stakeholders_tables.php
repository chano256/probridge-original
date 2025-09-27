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
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['date_of_birth', 'gender']);
            $table->string("national_id", 50)->unique()->nullable();
            $table->string("occupation", 50)->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->date("date_of_birth")->nullable();
            $table->enum("gender", ["Male","Female"])->nullable();
            $table->json("current_address")->nullable();
            $table->json("home_address")->nullable();
            $table->unsignedInteger("country_id")->nullable();
            $table->string("region", 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['date_of_birth', 'gender', 'current_address', 'home_address', 'country_id', 'region']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->date("date_of_birth")->nullable();
            $table->enum("gender", ["Male","Female"])->nullable();
        });
    }
};
