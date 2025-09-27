<?php

use App\Models\SchoolSpeciality;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('school_specialities', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->timestamps();
        });

        $specialities = array(
            ['name' => 'General'],
            ['name' =>  'Technical'],
            ['name' => 'Specialized']
        );
        foreach ($specialities as $sp) {
            SchoolSpeciality::create($sp);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_specialities');
    }
};
