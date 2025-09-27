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
        Schema::table('university_applications', function (Blueprint $table) {
            $table->dropForeign(['university_id']);
            $table->dropColumn(['university_id', 'grade_points', 'student_category']);

            $table->unsignedBigInteger('course_id');
            $table->foreign('course_id')->references('id')->on('courses')->noActionOnDelete();

            $table->unsignedBigInteger('approve_reject_by')->nullable();
            $table->foreign('approve_reject_by')->references('id')->on('users')->noActionOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('university_applications', function (Blueprint $table) {
            $table->unsignedBigInteger("university_id")->nullable();
            $table->string('student_category');
            $table->decimal('grade_points');

            $table->foreign('university_id')->references('id')->on('universities')->noActionOnDelete();

            $table->dropForeign(['course_id']);
            $table->dropColumn(['course_id']);

            $table->dropForeign(['approve_reject_by']);
            $table->dropColumn(['approve_reject_by']);
        });
    }
};
