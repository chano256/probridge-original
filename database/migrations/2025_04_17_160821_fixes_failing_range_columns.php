<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE universities ALTER COLUMN number_of_annual_intake TYPE varchar(100)");
            DB::statement("ALTER TABLE high_school_bios ALTER COLUMN intake_number TYPE varchar(100)");
            DB::statement("ALTER TABLE high_school_bios ALTER COLUMN population TYPE varchar(100)");
            DB::statement("ALTER TABLE high_school_bios ALTER COLUMN no_of_s4_candidates TYPE varchar(100)");
            DB::statement("ALTER TABLE high_school_bios ALTER COLUMN no_of_s6_candidates TYPE varchar(100)");
            DB::statement("ALTER TABLE high_school_bios ALTER COLUMN lot_number TYPE varchar(100)");
        } else {
            DB::statement("ALTER TABLE universities MODIFY COLUMN `number_of_annual_intake` varchar(100) default NULL");
            DB::statement("ALTER TABLE high_school_bios MODIFY COLUMN `intake_number` varchar(100) default NULL");
            DB::statement("ALTER TABLE high_school_bios MODIFY COLUMN `population` varchar(100) default NULL");
            DB::statement("ALTER TABLE high_school_bios MODIFY COLUMN `no_of_s4_candidates` varchar(100) default NULL");
            DB::statement("ALTER TABLE high_school_bios MODIFY COLUMN `no_of_s6_candidates` varchar(100) default NULL");
            DB::statement("ALTER TABLE high_school_bios MODIFY COLUMN `lot_number` varchar(100) default NULL");
        }

        Schema::table('high_school_bios', function (Blueprint $table) {
            $table->string("affiliated_body")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('high_school_bios', function (Blueprint $table) {
            $table->dropColumn("affiliated_body");
        });
    }
};
