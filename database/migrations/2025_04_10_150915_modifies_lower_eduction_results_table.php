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
        Schema::table('primary_seven_results', function (Blueprint $table) {
            $table->dropColumn("subject");

            $table->json("subjects")->nullable();
            $table->string("index_number", 50)->nullable();
        });

        Schema::table("senior_four_results", function (Blueprint $table) {
            $table->dropColumn("subject");

            $table->json("subjects")->nullable();
            $table->string("index_number", 50)->nullable();
        });

        Schema::table("senior_six_results", function (Blueprint $table) {
            $table->dropColumn("subject");

            $table->json("subjects")->nullable();
            $table->string("index_number", 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('primary_seven_results', function (Blueprint $table) {
            $table->dropColumn("subjects");
            $table->string("subject", 100)->nullable();
        });

        Schema::table("senior_four_results", function (Blueprint $table) {
            $table->dropColumn("subjects");
            $table->string("subject", 100)->nullable();
        });

        Schema::table("senior_six_results", function (Blueprint $table) {
            $table->dropColumn("subjects");
            $table->string("subject", 100)->nullable();
        });
    }
};
