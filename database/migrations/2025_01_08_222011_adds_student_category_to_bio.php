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
        Schema::table('student_bios', function (Blueprint $table) {
            $table->enum('student_category', ['International', 'Local', 'Refugee'])->default("Local");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_bios', function (Blueprint $table) {
            $table->dropColumn('student_category');
        });
    }
};
