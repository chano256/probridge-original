<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\County;
use App\Models\District;
use App\Models\Parish;
use App\Models\Student;
use App\Models\SubCounty;
use App\Models\Village;
use App\User;
use BaseUserFactory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class UserFactory extends BaseUserFactory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $home_address = [
            "district" => District::first()->name, 
            "county" =>  County::first()->name, 
            "sub_county" => SubCounty::first()->name,
            "parish" => Parish::first()->name,
            "village" => Village::first()->name
        ];

        return [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'fully_authenticated' => true,
            'primary_contact' => '256' . fake()->randomNumber(8, true),
            'secondary_contact' => '256' . fake()->randomNumber(8, true),
            'address' => $this->faker->address,
            'status' => 'active',
            'user_types' => 'Normal', // University','Student','Agent','School','Normal'
            'photo' => $this->faker->imageUrl,
            "home_address" => $home_address,
            "current_address" => $home_address,
            "country_id" => Country::first()->id,
            //"region" => "Central",
            "gender" => "Male"
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
    * Indicate that the model's email address should be unverified.
    */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending_verification',
        ]);
    }

    
    /**
    * Indicate that the model's email address should be unverified.
    */
    public function student(): static
    {
        return $this->state(fn (array $attributes) => [
            //
        ])->afterCreating(function (User $camp) {
            Student::factory()->bio()->create(['user_id' => $camp->id]);
        });
    }
}
