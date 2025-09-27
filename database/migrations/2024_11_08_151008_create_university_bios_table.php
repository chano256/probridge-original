<?php

use App\Models\AccreditationStatus;
use App\Models\AffiliatedBody;
use App\Models\ReligiousAffiliation;
use App\Models\SchoolRank;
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
        Schema::create('university_bios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("university_id");
            $table->enum("religious_affiliation", ReligiousAffiliation::get(["name"])->toArray());
            $table->enum("accreditation_status", AccreditationStatus::get(["name"])->toArray());
            $table->enum("affiliated_body", AffiliatedBody::get(["name"])->toArray());
            $table->enum("classification", ['Public', 'Private']);
            $table->enum("speciality", SchoolSpeciality::get(["name"])->toArray());
            $table->enum("rank", SchoolRank::get(["name"])->toArray());
            $table->integer("number_of_faculties");
            $table->string("website")->nullable();
            $table->timestamps();

            $table->foreign("university_id", "fk_bio_university_id")->references("id")->on("universities")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('university_bios');
    }
};
