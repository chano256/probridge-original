<?php

namespace Database\Seeders;

use Database\Seeders\BillingCategorySeeder;
use Database\Seeders\BillingSubCategorySeeder;
use Database\Seeders\CourseSeeder;
use Database\Seeders\FAQSeeder;
use Database\Seeders\PassportKeySeeder;
use Database\Seeders\SystemSettingSeeder;
use Database\Seeders\UniversityCodeSeeder;
use Database\Seeders\UniversityRankSeeder;
use Database\Seeders\DistrictSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RolePermissionSeeder::class);
        $this->call(UserSeeder::class);
        // $this->call(PassportKeySeeder::class);
        $this->call(CourseSeeder::class);
        $this->call(UniversityCodeSeeder::class);
        $this->call(UniversityRankSeeder::class);
        $this->call(BillingCategorySeeder::class);
        $this->call(BillingSubCategorySeeder::class);
        $this->call(SystemSettingSeeder::class);
        $this->call(FAQSeeder::class);
        // $this->call(class: DistrictSeeder::class);
    }
}
