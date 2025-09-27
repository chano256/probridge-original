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
        Schema::table('universities', function (Blueprint $table) {
            $table->dropColumn([
                'name', 'code', 'year_of_establishment', 'registration_number', 'logo', 'primary_contact', 'secondary_contact', 'email',
                'street', 'city', 'country_id', 'postal_code', 'latitude', 'longitude', 'accredited_date', 'charter_date', 'university_type',
                'speciality', 'motto'
            ]);
            $table->dropSoftDeletes();
        });

        Schema::table('campuses', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->string('name', 100)->unique();
            $table->longText('logo')->nullable();
            $table->string('primary_contact', 100);
            $table->string('secondary_contact', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('street', 100)->nullable();
            $table->string('city', 100);
            // $table->string('village', 100)->nullable();
            // $table->string('parish', 100)->nullable();
            // $table->string('subcounty', 100)->nullable();
            // $table->string('county', 100)->nullable();
            // $table->string('district', 100);
            // $table->string('sub_region', 100)->nullable();
            $table->unsignedBigInteger('country_id');
            $table->string('postal_code', 20);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->date('accredited_date')->nullable();
            $table->date('charter_date')->nullable();
            // $table->string('affiliation_body', 20)->nullable()->in(['national', 'international'])->default('national');
            $table->enum('university_type', ['public', 'private']);
            $table->enum('speciality', ['general', 'technical', 'specialized']);
            $table->longText('motto')->nullable();
            $table->softDeletes();
        });

        Schema::table('campuses', function (Blueprint $table) {
            $table->softDeletes();
        });
    }
};
