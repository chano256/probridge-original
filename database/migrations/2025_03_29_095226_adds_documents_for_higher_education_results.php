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
        Schema::table('student_attachments', function (Blueprint $table) {
            $table->longText("bachelors_degree_certificate")->nullable();
            $table->longText("bachelors_degree_transcript")->nullable();
            $table->longText("masters_degree_certificate")->nullable();
            $table->longText("masters_degree_transcript")->nullable();
            $table->longText("post_graduate_certificate")->nullable();
            $table->longText("post_graduate_transcript")->nullable();
            $table->longText("phd_certificate")->nullable();
            $table->longText("phd_transcript")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_attachments', function (Blueprint $table) {
            $table->dropColumn([
                "bachelors_degree_certificate",
                "bachelors_degree_transcript",
                "masters_degree_certificate",
                "masters_degree_transcript",
                "post_graduate_certificate",
                "post_graduate_transcript",
                "phd_certificate",
                "phd_transcript"
            ]);
        });
    }
};
