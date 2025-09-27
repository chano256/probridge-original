<?php

use App\Models\AccreditedSchool;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accredited_schools', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->boolean("isDeletable")->default(false);
            $table->timestamps();
        });

        $schools = array(
            ['name' => 'School of Agriculture'],
            ['name' => 'School of Business'],
            ['name' => 'School of Computer Science'],
            ['name' => 'School of Education'],
            ['name' => 'School of Engineering'],
            ['name' => 'School of Heath Science'],
            ['name' => 'School of Humanities and Social Science'],
            ['name' => 'School of Natural Science'],
            ['name' => 'School of Veterinary'],
            ['name' => 'School of Law']
        );

        foreach ($schools as $sch) {
            AccreditedSchool::create($sch);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accredited_schools');
    }
};
