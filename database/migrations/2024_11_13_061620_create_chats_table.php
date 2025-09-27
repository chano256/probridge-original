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
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->boolean("active")->default(true);
            $table->unsignedBigInteger("started_by");
            $table->boolean("isDeletable")->default(true);
            $table->boolean("deleted")->default(false);
            $table->timestamps();

            $table->foreign("started_by", "fk_chat_owner_id")->references("id")->on("users")->onDelete("cascade");
            ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
