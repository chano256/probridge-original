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
        Schema::table('users', function (Blueprint $table) {
            $table->longText("wallpaper")->nullable();
        });

        // drop column from universities, agents, schools and students
        Schema::table('universities', function (Blueprint $table) {
            $table->dropColumn("wallpaper");
        });
        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn("wallpaper");
        });
        Schema::table('high_schools', function (Blueprint $table) {
            $table->dropColumn("wallpaper");
        });
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn("wallpaper");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn("wallpaper");
        });

        Schema::table('universities', function (Blueprint $table) {
            $table->longText("wallpaper")->nullable();
        });
        Schema::table('agents', function (Blueprint $table) {
            $table->longText("wallpaper")->nullable();
        });
        Schema::table('high_schools', function (Blueprint $table) {
            $table->longText("wallpaper")->nullable();
        });
        Schema::table('students', function (Blueprint $table) {
            $table->longText("wallpaper")->nullable();
        });
    }
};
