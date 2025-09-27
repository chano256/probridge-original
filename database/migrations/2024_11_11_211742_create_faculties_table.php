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
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("accredited_school_id");
            $table->unsignedBigInteger("campus_id");
            $table->boolean("deleted")->default(false);
            $table->timestamps();

            $table->foreign("accredited_school_id", "fk_fac_school_id")->references("id")->on("accredited_schools")->onDelete("cascade");
            $table->foreign("campus_id", "fk_fac_campus_id")->references("id")->on("campuses")->onDelete("cascade");
            ;

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faculties');
    }
};
