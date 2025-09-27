<?php

use App\Models\AffiliatedBody;
use App\Models\ReligiousAffiliation;
use App\Models\SchoolGender;
use App\Models\SchoolLevel;
use App\Models\SchoolType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('high_school_bios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("school_id");
            $table->enum("school_type", SchoolType::get(["name"])->toArray());
            $table->enum("School_gender", SchoolGender::get(["name"])->toArray());
            $table->enum("religious_affiliation", ReligiousAffiliation::get(["name"])->toArray());
            $table->enum("level", SchoolLevel::get(["name"])->toArray());
            $table->integer("population");
            $table->text("description");
            $table->integer("no_of_s4_candidates");
            $table->integer("no_of_s6_candidates");
            $table->integer("intake_number");
            $table->integer("lot_number");
            $table->string("website")->nullable();
            $table->timestamps();

            $table->foreign("school_id", "fk_schbio_school_id")->references("id")->on("high_schools")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('high_school_bios');
    }
};
