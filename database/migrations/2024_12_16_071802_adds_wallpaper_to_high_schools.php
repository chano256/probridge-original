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
        Schema::table('high_schools', function (Blueprint $table) {
            $table->longText('wallpaper')->nullable();
        });

        Schema::table('agents', function (Blueprint $table) {
            $table->longText('wallpaper')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('high_schools', function (Blueprint $table) {
            $table->dropColumn('wallpaper');
        });

        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn('wallpaper');
        });
    }
};
