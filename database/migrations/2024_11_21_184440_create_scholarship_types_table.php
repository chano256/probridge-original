<?php

use App\Models\ScholarshipType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scholarship_types', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->timestamps();
        });

        $types = array(
            ['name' => "Merit-based"],
            ['name' => "Need-based"],
            ['name' => "Government Funded"],
            ['name' => "Program Speceific"],
            ['name' => "University Specific"],
            ['name' => "Private/Corporate Sponsored"]
        );

        foreach ($types as $type) {
            ScholarshipType::create($type);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_types');
    }
};
