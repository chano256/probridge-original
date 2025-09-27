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
        Schema::create('student_career_choices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("student_id");
            $table->longtext("universities");
            $table->longText("courses");
            $table->timestamps();

            $table->foreign("student_id", "fk_choices_student_id")->references("id")->on("students")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_career_choices');
    }
};
