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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("sender_id");
            $table->unsignedBigInteger("receiver_id");
            $table->unsignedBigInteger("chat_id");
            $table->dateTime("read_at")->nullable();
            $table->text("message_text");
            $table->boolean("deleted")->default(false);
            $table->timestamps();

            $table->foreign("sender_id", "fk_chat_sender_id")->references("id")->on("users")->onDelete("cascade");
            $table->foreign("receiver_id", "fk_chat_rec_id")->references("id")->on("users")->onDelete("cascade");
            $table->foreign("chat_id", "fk_message_chat")->references("id")->on("chats")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
