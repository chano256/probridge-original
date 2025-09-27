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
        DB::statement("ALTER TABLE universities ADD COLUMN no_of_views integer  default 0;");
        DB::statement("ALTER TABLE students ADD COLUMN no_of_views integer  default 0;");
        DB::statement("ALTER TABLE agents ADD COLUMN no_of_views integer  default 0;");
        DB::statement("ALTER TABLE high_schools ADD COLUMN no_of_views integer  default 0;");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE universities DROP COLUMN no_of_views");
        DB::statement("ALTER TABLE students DROP COLUMN no_of_views");
        DB::statement("ALTER TABLE agents DROP COLUMN no_of_views");
        DB::statement("ALTER TABLE high_schools DROP COLUMN no_of_views");
    }
};
