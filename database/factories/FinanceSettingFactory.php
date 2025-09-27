<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FinanceSetting>
 */
class FinanceSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_id" => auth()->user()->id,
            "end_of_fiscal_year_month" => fake()->monthName(),
            "end_of_fiscal_year_day" => fake()->numberBetween(1,12),
            "start_of_fiscal_year_month" => fake()->monthName(),
            "start_of_fiscal_year_day" => fake()->numberBetween(1,30),
            "currency" => fake()->randomElement(["UGX","USD","KSH","TSH"]),
        ];
    }
}
