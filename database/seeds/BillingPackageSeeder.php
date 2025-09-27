<?php

namespace Database\Seeders;

use App\Models\BillingPackage;
use App\Models\BillingSubCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BillingPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subs = BillingSubCategory::get();

        $plans = [
            ['title' => 'Pro Quarterly', 'frequency'=> 'Quarterly', 'price' => 500000, 'description' => null],
            ['title' => 'Pro Yearly', 'frequency'=> 'Annually', 'price' => 1350000, 'description' => null],
            ['title' => 'Pro Monthly', 'frequency'=> 'Monthly', 'price' => 35000, 'description' => null]
        ];
        foreach ($subs as $sub) {
            foreach ($plans as $plan) {
                $plan['billing_sub_category_id'] = $sub->id;
                BillingPackage::create($plan);
            }
        }
    }
}
