<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scholarship_eligibility_creterias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("scholarship_id");
            $table->string("nationality");
            $table->integer("min_age");
            $table->integer("max_age");
            $table->string("academic_performance");
            $table->string("financial need");
            $table->string("program_of_study");
            $table->string("geographical_location");
            $table->string("gender_focus");
            $table->string("special requirements");

            $table->foreign("scholarship_id", "fk_ceteria_scholarship_id")->references("id")->on("scholarships");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_eligibility_creterias');
    }
};
