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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("receiver_id");
            //application_fee,subscription_fee,scholarship_fee,bank_charge,advert
            $table->string("txn_code");
            $table->string("transaction_type");
            $table->unsignedBigInteger("processed_by");
            $table->decimal("amount");
            $table->text("reason")->nullable();


            //mobile_money,ussd,internet_banking,payway
            $table->string("channel")->nullable();
            $table->boolean("deleted")->default(false);
            $table->timestamps();

            $table->foreign("receiver_id")->references("id")->on("users")->onDelete("cascade");
            $table->foreign("processed_by")->references("id")->on("users")->noActionOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
