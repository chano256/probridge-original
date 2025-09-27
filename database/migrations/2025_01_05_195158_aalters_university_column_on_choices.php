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
        DB::statement("ALTER TABLE student_career_choices DROP COLUMN universities");
        Schema::table('student_career_choices', function (Blueprint $table) {
            $table->unsignedBigInteger("university_id");
            $table->foreign("university_id")->references("id")->on("universities")->noActionOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_career_choices', function (Blueprint $table) {
            $table->dropIfExists("cuniversity_id");
        });
    }
};
