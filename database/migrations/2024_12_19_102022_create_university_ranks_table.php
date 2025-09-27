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
        Schema::create('university_ranks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("code")->unique();
            $table->integer("rank");
            $table->boolean("deleted")->default(false);
            $table->timestamps();

            $table->foreign("code", "fk_university_code_ranks")->references("id")->on("university_codes");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('university_ranks');
    }
};
