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
        Schema::table('students', function (Blueprint $table) {
            $table->unsignedBigInteger('agent_id')->nullable();
        });

        Schema::table('high_schools', function (Blueprint $table) {
            $table->unsignedBigInteger('agent_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('agent_id');
        });

        Schema::table('high_schools', function (Blueprint $table) {
            $table->dropColumn('agent_id');
        });
    }
};
