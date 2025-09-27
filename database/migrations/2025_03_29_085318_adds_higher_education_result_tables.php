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
        Schema::create('bachelors_degree_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("student_id");
            $table->unsignedBigInteger("university_id");
            $table->unsignedBigInteger("course_id");
            $table->integer("year");
            $table->string("class", 100);
            $table->decimal("cgpa", 4, 2);
            $table->timestamps();

            $table->foreign("student_id", "fk_bachelors_degree_results_student_id")->references("id")->on("students")->onDelete("cascade");
        });

        Schema::create('post_graduate_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("student_id");
            $table->unsignedBigInteger("university_id");
            $table->unsignedBigInteger("course_id");
            $table->integer("year");
            $table->string("class", 100);
            $table->decimal("cgpa", 4, 2);
            $table->timestamps();

            $table->foreign("student_id", "fk_post_graduate_results_student_id")->references("id")->on("students")->onDelete("cascade");
        });

        Schema::create('masters_degree_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("student_id");
            $table->unsignedBigInteger("university_id");
            $table->unsignedBigInteger("course_id");
            $table->integer("year");
            $table->string("class", 100);
            $table->decimal("cgpa", 4, 2);
            $table->timestamps();

            $table->foreign("student_id", "fk_masters_degree_results_student_id")->references("id")->on("students")->onDelete("cascade");
        });

        Schema::create('phd_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("student_id");
            $table->unsignedBigInteger("university_id");
            $table->unsignedBigInteger("course_id");
            $table->integer("year");
            $table->string("class", 100);
            $table->decimal("cgpa", 4, 2);
            $table->timestamps();

            $table->foreign("student_id", "fk_phd_results_student_id")->references("id")->on("students")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phd_results');
        Schema::dropIfExists('masters_degree_results');
        Schema::dropIfExists('post_graduate_results');
        Schema::dropIfExists('bachelors_degree_results');
    }
};
