<?php

use App\Models\AffiliatedBody;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('affiliated_bodies', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->timestamps();
        });

        $affBodies = array(["name" => "National"], ["name" => "International"]);
        foreach ($affBodies as $aff) {
            AffiliatedBody::create($aff);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliated_bodies');
    }
};
