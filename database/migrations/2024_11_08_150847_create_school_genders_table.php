<?php

use App\Models\SchoolGender;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('school_genders', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->timestamps();
        });

        $schoolGenders = array(["name" => "Boys"],["name" => "Girls"], ["name" => "Mixed"]);
        foreach ($schoolGenders as $gender) {
            SchoolGender::create($gender);
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_genders');
    }
};
