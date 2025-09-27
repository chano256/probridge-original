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
            $table->bigInteger("application_fee")->default(0);

        });

        Schema::table('university_applications', function (Blueprint $table) {
            $table->bigInteger("amount_to_pay")->default(0);
            $table->bigInteger("balance")->default(0);
            $table->string("payment_ref_number")->nullable();
            $table->boolean("draft")->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn("application_fee");
        });

        Schema::table('university_applications', function (Blueprint $table) {
            $table->dropColumn("amount_to_pay");
            $table->dropColumn("balance");
            $table->dropColumn("payment_ref_number");
            $table->dropColumn("draft");
        });
    }
};
