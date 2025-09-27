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
        Schema::create('schools_galleries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("school_id");
            $table->longText("image");
            $table->text("description");
            $table->timestamps();

            $table->foreign("school_id", "fk_gallery_school_id")->references("id")->on("high_schools")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools_galleries');
    }
};
