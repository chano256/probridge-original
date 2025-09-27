<?php

namespace Database\Factories;

use App\Models\OauthClient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class OauthClientFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = OauthClient::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => $this->faker->uuid,
            'name' => substr($this->faker->word, -10),
            'user_id' => null,
            'secret' => 'EOZQw2CLTY7NSchi1JLnEpLr1rX8NXhi40JzaFgda',
            'password_client' => 1,
            'revoked' => 0,
            'personal_access_client' => 0,
            'redirect' => ''
        ];
    }
}
