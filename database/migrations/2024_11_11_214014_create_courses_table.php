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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("department_id");
            $table->enum("level", ['Diploma', 'Certificate', 'Degree', 'Post graduate', 'Under graduate']);
            $table->enum("mode_of_study", ModeOfStudy::get(["name"])->toArray());
            $table->integer("Tuition");
            $table->boolean("offers_bursaries");
            $table->boolean("offers_scholarships");
            $table->text("scholarship_details")->nullable();
            $table->text("bursary_details")->nullable();
            $table->boolean("deleted")->default(false);
            $table->timestamps();

            $table->foreign("department_id", "fk_course_dep_id")->references("id")->on("faculty_departments")->onDelete("cascade");
            ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
