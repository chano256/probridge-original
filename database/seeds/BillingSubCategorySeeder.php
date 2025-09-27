<?php

namespace Database\Seeders;

use App\Models\BillingCategory;
use App\Models\BillingSubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;

class BillingSubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cats = BillingCategory::get();
        foreach ($cats as $cat) {
            $subs =[];
            switch ($cat->name) {
                case 'Communications':
                    $subs = ['Notifications'];
                    break;
                case 'Documents':
                    $subs = ['Application feedback', 'Team performance', 'General reports'];
                    break;
                case 'Performance':
                    ['User engagement', 'Application process', 'Performance'];
                    break;
                case 'Application Fees':
                    [];
                    break;
                default:
                    [];
                    break;
            }
            foreach ($subs as $sub) {
                $features = Config::get('billingfeatures.'.strtolower($sub));
                if ($features) {
                    BillingSubCategory::create(['name'=> $sub, 'billing_category_id' => $cat->id, 'features' => $features]);
                }
            }
        }
    }
}
