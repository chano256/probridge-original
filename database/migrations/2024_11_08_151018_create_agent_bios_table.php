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
        Schema::create('agent_bios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("agent_id");
            $table->timestamps();

            $table->foreign("agent_id", "fk_bio_agent_id")->references("id")->on("agents")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_bios');
    }
};
