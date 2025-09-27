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
        Schema::create('university_applications', function (Blueprint $table) {
            $table->id();
            $table->enum('channel', ['online', 'manual'])->default('online');
            $table->unsignedBigInteger("student_id");
            $table->unsignedBigInteger("university_id");
            $table->string('intake_period');
            $table->string('student_category');
            $table->decimal('grade_points');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('deleted')->default(false);

            $table->timestamps();

            $table->foreign("student_id")->references("id")->on("students")->noActionOnDelete();
            $table->foreign("university_id")->references("id")->on("universities")->noActionOnDelete();
        });

        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("application_id");
            $table->string("type");
            $table->string("path");

            $table->foreign("application_id")->references("id")->on("university_applications")->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_documents');
        Schema::dropIfExists('university_applications');
    }
};
