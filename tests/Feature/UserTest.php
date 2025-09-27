<?php

namespace Tests\Feature;

use App\Models\Role;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Passport;
use Tests\TestCase;

class UserTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanGetAllUsers()
    {
        $this->login();

        $response = $this->getJson(route('user.index'));
        $response->assertStatus(200);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanGetSingleUsers()
    {
        $user = $this->login();

        $response = $this->getJson(route('user.show', $user->id));
        $response->assertStatus(200);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanUpdateKyc()
    {
        $user = $this->login(['update user']);

        $data = User::factory()->make()->toArray();

        $response = $this->patchJson(route('user.update', $user->id), $data);
        $response->assertStatus(200);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanActivateUser()
    {
        $user = $this->login(['activate user']);
        $user->status = 'inactive'; // inactive user
        $user->save();

        $response = $this->patchJson(route('user.activate', $user->id));
        $response->assertStatus(200);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanDeactivateUser()
    {
        $user = $this->login(['deactivate user']);
        $user->status = 'active'; // active user
        $user->save();

        $response = $this->patchJson(route('user.deactivate', $user->id));
        $response->assertStatus(200);
    }


    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanSuspendUser()
    {
        $user = $this->login([]);
        $user->status = 'active'; // active user
        $user->save();

        $response = $this->patchJson(route('user.suspend', $user->id));
        $response->assertStatus(200);
    }

    /**
    * A basic test example.
    *
    * @return void
    */
    public function testLoggedInAuthenticatedUserCanApproveUser()
    {
        $user = $this->login([]);
        $user->status = 'pending_verfication'; // active user
        $user->save();

        $response = $this->patchJson(route('user.approve', $user->id));
        $response->assertStatus(200);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanAttachRoleToUser()
    {
        $user = User::factory()->create();
        Passport::actingAs($user);

        $data = Role::factory()->create();
        $role_data = ['roles' => $data->pluck('name')->toArray()];

        $response = $this->patchJson(route('user.role.assign', $user->id), $role_data);

        $response->assertStatus(200);
    }

     /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanRegisterUser()
    {
        $user = $this->login();

        $data = User::factory()->make(['user_types' => 'Student'])->toArray();
        $data['password'] = "Pass@20192";
        $data['password_confirmation'] = "Pass@20192";

        unset($data['photo']);

        $response = $this->postJson(route('auth.register'), $data);
        $response->assertStatus(201);
    }


    // /**
    //  * A basic test example.
    //  *
    //  * @return void
    //  */
    // public function testLoggedInAuthenticatedUserCanDetachRoleFromUser()
    // {
    //     $user = User::factory()->create();
    //     Auth::loginUsingId($user->id);

    //     $response = $this->patchJson(route('user.role.detach', $user->id));
    //     $response->assertStatus(200);
    // }

    // /**
    //  * A basic test example.
    //  *
    //  * @return void
    //  */
    // public function testLoggedInAuthenticatedUserCanAttachPermissionToUser()
    // {
    //     $user = $this->login([]);

    //     $response = $this->patchJson(route('user.approve', $user->id));
    //     $response->assertStatus(200);
    // }

    // /**
    //  * A basic test example.
    //  *
    //  * @return void
    //  */
    // public function testLoggedInAuthenticatedUserCanDetachPermisssionFromUser()
    // {
    //     $user = $this->login([]);

    //     $response = $this->patchJson(route('user.approve', $user->id));
    //     $response->assertStatus(200);
    // }

    /**
    * A basic test example.
    *
    * @return void
    */
    public function testLoggedInAuthenticatedUserCanGetProfile()
    {
        $user = $this->login();

        $response = $this->getJson(route('user.profile', $user->id));
        $response->assertStatus(200);
    }

    /**
    * A basic test example.
    *
    * @return void
    */
    public function testLoggedInAuthenticatedUserCanChangePassword()
    {
        $this->login();

        $new = fake()->password(10) . "Ab23@#";
        $data = [
            'current_password' => 'password',
            'new_password' => $new,
            'new_password_confirmation' => $new,
        ];
        $response = $this->patchJson(route('user.change.password'), $data);
        $response->assertStatus(200);
    }
}
