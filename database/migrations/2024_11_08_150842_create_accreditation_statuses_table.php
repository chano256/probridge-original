<?php

use App\Models\AccreditationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accreditation_statuses', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->timestamps();
        });

        $accStatuses = array(["name" => "Chattered"], ["name" => "Licensed"]);
        foreach ($accStatuses as $acc) {
            AccreditationStatus::create($acc);
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accreditation_statuses');
    }
};
