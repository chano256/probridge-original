<?php

namespace Database\Factories;

use App\Models\BillingCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BillingSubCategory>
 */
class BillingSubCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "billing_category_id" => BillingCategory::factory()->create()->id,
            "name" => fake()->word,
            "features" => fake()->randomElements(["User Metrics", "Financial Analysis", "System failures", "Forecast", "User retention"])
        ];
    }
}
