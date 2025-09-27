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
            $table->unsignedBigInteger("submitted_by")->nullable();
            $table->foreign("submitted_by")->references("id")->on("users")->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('university_applications', function (Blueprint $table) {
            $table->dropColumn("submitted_by");
        });
    }
};
