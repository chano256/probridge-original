<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->date("date_of_birth")->nullable();
            $table->unsignedBigInteger("user_id");
            $table->enum("gender", ["Male","Female"])->nullable();
            $table->boolean("deleted")->default(false);
            $table->timestamps();

            $table->foreign("user_id", "fk_student_id")->references("id")->on("users")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
