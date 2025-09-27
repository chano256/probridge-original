<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       // Schema::disableForeignKeyConstraints();
        //Schema::dropIfExists("scholarship_organizations");
        Schema::table('scholarship_organizations', function (Blueprint $table) {
            //$table->string('category');
            $table->string('mission');
            $table->string('vision');
            $table->text('about');
            $table->string('secondary_contact')->nullable();
            $table->string('map_link')->nullable();
            $table->longtext("address")->nullable();
            $table->string("postal_address")->nullable();
        });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       // Schema::disableForeignKeyConstraints();
       // Schema::dropIfExists("scholarship_organizations");
       // Schema::enableForeignKeyConstraints();
    }
};
