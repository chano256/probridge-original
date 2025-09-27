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
        Schema::create('arenas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("user_id");
            $table->longText('agents')->nullable();
            $table->longText('scholarships')->nullable();
            $table->longText('universities')->nullable();
            $table->longText('high_schools')->nullable();
            $table->longText('students')->nullable();
            $table->boolean("completed")->default(false);
            $table->boolean("draft")->default(false);
            $table->boolean("deleted")->default(false);

            $table->timestamps();

            $table->foreign("user_id", "fk_arena_user_id")->references("id")->on("users");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arenas');
    }
};
