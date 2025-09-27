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
        Schema::table('courses', function (Blueprint $table) {
            $table->bigInteger('tuition_per_sem')->nullable();
            $table->longtext('relevant_subjects')->nullable();
            $table->longText('desired_subjects')->nullable();
            $table->longText('essential_subjects')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('tuition_per_sem');
            $table->dropColumn('relevant_subjects');
            $table->dropColumn('desired_subjects');
            $table->dropColumn('essential_subjects');
        });
    }
};
