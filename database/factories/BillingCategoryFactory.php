<?php

namespace Database\Factories;

use App\Models\BillingCategory;
use App\Models\BillingSubCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BillingCategory>
 */
class BillingCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => fake()->word()
        ];
    }

    public function withSubCategories(): static
    {
        return $this->state(fn (array $attributes) => [
        ])->afterCreating(function (BillingCategory $cat) {
            BillingSubCategory::factory()->create(['billing_category_id' => $cat->id]);
        });
    }
}
