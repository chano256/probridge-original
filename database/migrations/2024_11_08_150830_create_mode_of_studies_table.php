<?php

use App\Models\ModeOfStudy;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mode_of_studies', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->timestamps();
        });

        $modes = array(
            ['name' => 'On Campus'],
            ['name' => 'Online'],
            ['name' => 'Research']
        );

        foreach ($modes as $m) {
            ModeOfStudy::create($m);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mode_of_studies');
    }
};
