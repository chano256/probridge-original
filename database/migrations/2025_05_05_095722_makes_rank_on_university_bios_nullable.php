<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE university_bios ALTER COLUMN rank DROP NOT NULL;");
            DB::statement("ALTER TABLE university_bios ALTER COLUMN number_of_faculties DROP NOT NULL;");
            DB::statement("ALTER TABLE courses ALTER COLUMN level TYPE varchar(100)");
            
        } else {
            DB::statement("ALTER TABLE university_bios MODIFY COLUMN `rank` int UNSIGNED default NULL;");
            DB::statement("ALTER TABLE university_bios MODIFY COLUMN `number_of_faculties` int UNSIGNED default NULL;");
            DB::statement("ALTER TABLE courses MODIFY COLUMN `level` varchar(100) default NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
