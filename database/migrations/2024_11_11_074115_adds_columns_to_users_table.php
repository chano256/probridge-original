<?php

use App\Models\UserType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('login_attempts', false, true)->default(0);
            $table->longText('photo')->nullable();
            $table->string('primary_contact', 20);
            $table->string('secondary_contact', 20)->nullable();
            $table->string('address')->nullable();
            $table->dateTime('last_password_reset_date')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended', 'pending_verfication'])->default('pending_verfication');
            $table->enum("user_types", UserType::get(["name"])->toArray())->default("Normal");
            $table->dateTime('last_login')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['login_attempts', 'photo', 'primary_contact', 'secondary_contact', 'address', 'last_password_reset_date', 'status', 'user_types', 'last_login']);
        });
    }
};
