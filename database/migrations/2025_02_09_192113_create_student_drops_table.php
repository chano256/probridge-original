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
        Schema::create('student_drops', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("student_id");
            $table->longText("reasons");
            $table->timestamps();

            $table->foreign("student_id")->references("id")->on("students")->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_drops');
    }
};
