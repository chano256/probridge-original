<?php

use App\Models\SchoolRank;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('school_ranks', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->timestamps();
        });

        $ranks = array(["name" => "National"], ["name" => "International"]);
        foreach ($ranks as $rank) {
            SchoolRank::create($rank);
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_ranks');
    }
};
