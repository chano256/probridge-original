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
        Schema::table('courses', function (Blueprint $table) {
            $table->string("shortname")->default("PROBRIDGE");
        });

        Schema::table('scholarships', function (Blueprint $table) {
            $table->unsignedBigInteger("course_id")->nullable();
            $table->foreign('course_id')->references('id')->on('courses')->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn("shortname");
        });

        Schema::table('scholarships', function (Blueprint $table) {
            $table->dropForeign("scholar_course_id");
            $table->dropColumn("course_id");
        });
    }
};
