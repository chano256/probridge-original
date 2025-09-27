<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('high_schools', function (Blueprint $table) {
            $table->string("motto")->nullable()->change();
            $table->year("year_of_registration")->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('high_schools', function (Blueprint $table) {
            $table->string("motto")->change();
            $table->year("year_of_registration")->change();
        });
    }
};
