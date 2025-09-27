<?php

use App\Models\ReligiousAffiliation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('religious_affiliations', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->timestamps();
        });

        $religiousAffs = array(["name" => "Christian"], ["name" => "Islamic"], ["name" => "Secular"]);
        foreach ($religiousAffs as $aff) {
            ReligiousAffiliation::create($aff);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('religious_affiliations');
    }
};
