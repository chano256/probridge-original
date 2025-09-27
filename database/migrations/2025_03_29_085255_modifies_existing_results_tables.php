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
            $table->string("school_name", 100);
            $table->integer("district_id");
            $table->integer("division");
            $table->integer("year");
            $table->renameColumn("grade", "aggregates");
        });

        Schema::table('senior_four_results', function (Blueprint $table) {
            $table->string("school_name", 100);
            $table->integer("district_id");
            $table->integer("division");
            $table->integer("year");
            $table->renameColumn("grade", "aggregates");
        });

        Schema::table('senior_six_results', function (Blueprint $table) {
            $table->string("school_name", 100);
            $table->integer("district_id");
            $table->integer("division");
            $table->integer("year");
            $table->renameColumn("grade", "aggregates");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('primary_seven_results', function (Blueprint $table) {
            $table->dropColumn(["school_name", "district_id", "division", "year"]);
            $table->renameColumn("aggregates", "grade");
        });

        Schema::table('senior_four_results', function (Blueprint $table) {
            $table->dropColumn(["school_name", "district_id", "division", "year"]);
            $table->renameColumn("aggregates", "grade");
        });

        Schema::table('senior_six_results', function (Blueprint $table) {
            $table->dropColumn(["school_name", "district_id", "division", "year"]);
            $table->renameColumn("aggregates", "grade");
        });
    }
};
