<?php

namespace Database\Factories;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "receiver_id" => User::factory()->create()->id,
            "txn_code" => fake()->word(),
            //application_fee,subscription_fee,scholarship_fee,bank_charge,advert
            "transaction_type" => fake()->randomElement(["application_fee","subscription_fee","scholarship_fee","bank_charge","advert"]),
            "processed_by" =>  User::factory()->create()->id,
            "amount" => fake()->numberBetween(10,10000),
            "reason" => fake()->paragraph,
            "channel" => fake()->randomElement(["Mobile_Money","Cheque","Bank"])
        ];
    }
}
