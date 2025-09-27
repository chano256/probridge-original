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
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->unsignedBigInteger("student_id");
            $table->unsignedBigInteger("scholarship_id");
            $table->boolean("active")->default(true);

            $table->foreign("student_id", "fk_sp_applic_student_id")->references("id")->on("students")->onDelete("cascade");
            $table->foreign("student_id", "fk_sp_applic_sponsorship_id")->references("id")->on("scholarships")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->dropForeign("fk_sp_applic_student_id");
            $table->dropForeign("fk_sp_applic_sponsorship_id");
            $table->dropColumn("student_id");
            $table->dropColumn("scholarship_id");
        });
    }
};
