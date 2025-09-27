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
        Schema::create('universities_galleries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("university_id");
            $table->longText("image");
            $table->text("description");
            $table->timestamps();

            $table->foreign("university_id", "fk_gallery_university_id")->references("id")->on("universities")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universities_galleries');
    }
};
