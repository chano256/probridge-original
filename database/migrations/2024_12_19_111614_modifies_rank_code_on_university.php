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
            DB::statement("ALTER TABLE universities ALTER COLUMN code TYPE varchar(100);");
            DB::statement("ALTER TABLE universities ALTER COLUMN code SET DEFAULT 'PROBRIDGE';");

            DB::statement("ALTER TABLE university_bios ALTER COLUMN rank TYPE integer USING rank::integer;");
            DB::statement("ALTER TABLE university_bios ALTER COLUMN rank DROP DEFAULT;");
        } else {
            DB::statement("ALTER TABLE universities MODIFY COLUMN `code` varchar(100) default 'PROBRIDGE';");
            DB::statement("ALTER TABLE university_bios MODIFY COLUMN `rank` int UNSIGNED default NULL;");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            //
        });
    }
};
