<?php

namespace Tests\Feature;

use App\Models\HighSchool;
use App\Models\OauthClient;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testUserCanLogin()
    {
        $client = OauthClient::factory()->create();
        $user = User::factory()->create();

        $credentials = [
            "client_id" => $client->id,
            "grant_type" => "password",
            "client_secret" => $client->secret,
            "username" => $user->email,
            "password" => 'password'
        ];

        $response = $this->postJson(route('auth.login'), $credentials);
        $response->assertStatus(200);
        $response->assertJsonStructure(['token_type', 'expires_in', 'access_token', 'refresh_token']);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testUserCannotLoginWithIncorrectClientCredentials()
    {
        $faker = $this->faker;
        $user = User::factory()->create();

        $credentials = [
            "client_id" => $faker->uuid,
            "grant_type" => "password",
            "client_secret" => $faker->uuid,
            "username" => $user->email,
            "password" => 'password',
            "scope" => "*"
        ];

        $response = $this->postJson(route('auth.login'), $credentials);
        $response->assertStatus(401);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testUserCanRegister()
    {
        $faker = $this->faker;

        $password = $faker->password(10) . "23@#";
        $data = [
            'name' => $faker->name('Male'),
            'email' => $faker->email,
            'primary_contact' => '256' .$faker->randomNumber(9),
            'password' => $password,
            'password_confirmation' => $password,
            'address' => $faker->address,
            'user_types' => 'Normal'
        ];

        $response = $this->postJson(route('auth.register'), $data);
        $response->assertStatus(201);

        $this->assertDatabaseHas('users', [
            'email' => $data['email'],
            'primary_contact' => $data['primary_contact'],
            'parent_id' => null
        ]);
    }

    
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testUserCanRegisterAnotherUser()
    {
        $faker = $this->faker;

        $authUser = $this->login();

        $password = $faker->password(10) . "23@#";
        $data = [
            'name' => $faker->name('Male'),
            'email' => $faker->email,
            'primary_contact' => '256' .$faker->randomNumber(9),
            'password' => $password,
            'password_confirmation' => $password,
            'address' => $faker->address,
            'user_types' => 'Normal'
        ];

        $response = $this->postJson(route('auth.register'), $data);
        $response->assertStatus(201);

        $this->assertDatabaseHas('users', [
            'email' => $data['email'],
            'primary_contact' => $data['primary_contact'],
            'parent_id' => $authUser->id
        ]);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testUserCanRegisterStudentToHighSchool()
    {
        $user = User::factory()->create(['user_types' => 'School']);

        $user = $this->login([], $user);
        
        // since factories not yet creating related item for parent table
        // creating it manually for now
        HighSchool::factory()->create(['user_id' => $user->id]);

        $faker = $this->faker;

        $password = $faker->password(10) . "23@#";
        $data = [
            'name' => $faker->name('Male'),
            'email' => $faker->email,
            'primary_contact' => '256' .$faker->randomNumber(9),
            'password' => $password,
            'password_confirmation' => $password,
            'address' => $faker->address,
            'user_types' => 'Student'
        ];

        $response = $this->postJson(route('auth.register'), $data);
        $response->assertStatus(201);

        // $school = HighSchool::whereUserId($user->id)->first();
        // $this->assertDatabaseHas('students', [
        //     'school_id' => $school->id
        // ]);
    }
}
