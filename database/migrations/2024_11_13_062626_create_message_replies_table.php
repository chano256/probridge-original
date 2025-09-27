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
        Schema::create('message_replies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("message_id");
            $table->unsignedBigInteger("replying_user");
            $table->text("reply_text");
            $table->boolean("deleted")->default(false);
            $table->timestamps();

            $table->foreign("message_id", "fk_reply_message_id")->references("id")->on("messages")->onDelete("cascade");
            $table->foreign("replying_user", "fk_reply_user_id")->references("id")->on("users")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message_replies');
    }
};
