<?php

namespace Database\Factories;

use App\Models\BillingSubCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BillingPackage>
 */
class BillingPackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "billing_sub_category_id" => BillingSubCategory::factory()->create()->id,
            "title" => fake()->word,
            "price" => fake()->numberBetween(100,5000),
            "frequency" => fake()->randomElement(["Annually","Quarterly","Monthly"]),
            "description" => fake()->paragraph(),
            "stakeholder" => fake()->randomElement(["School","Agent","Student","University"]),
        ];
    }
}
