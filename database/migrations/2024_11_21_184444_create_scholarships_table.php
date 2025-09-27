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
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->unsignedBigInteger("scholarship_type_id");
            $table->unsignedBigInteger("sponsoring_organization_id");
            $table->integer("available_slots");
            $table->date("start_date");
            $table->date("end_date");
            $table->date("application_deadline");
            $table->integer("total_scholarship_value");
            $table->timestamps();

            $table->foreign("scholarship_type_id", "fk_scholarship_type_id")->references("id")->on("scholarship_types");
            $table->foreign("sponsoring_organization_id", "fk_scholarship_organization_id")->references("id")->on("scholarship_organizations");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarships');
    }
};
