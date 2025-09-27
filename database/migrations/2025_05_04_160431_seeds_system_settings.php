<?php

use App\Models\SystemSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $settings = SystemSetting::first();
        if (is_null($settings)) {
            $settings = new SystemSetting();
            $settings->email = 'Probridge@gmail.com';
            $settings->phone_number = '2567786253763';
            $settings->whatsapp_number = '2567786253763';
            $settings->display_name = 'Probridge';
            $settings->save();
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
