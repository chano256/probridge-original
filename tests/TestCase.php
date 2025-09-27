<?php

namespace Tests;

use App\Models\Permission;
use App\Models\Role;
use App\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use WithFaker;

    /**
     * Attemps to login via passport
     */
    public function login(array $permissions = [], $user = null)
    {
        // Clear the Spatie permissions cache using the service container
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($permissions as $p) {
            Permission::factory()->create(['name' => $p]);
        }

        $role = Role::factory()->create();
        //$role->givePermissionTo($permissions);

        if (!$user) {
            $user = User::factory()->create();
        }

        $user->assignRole($role->name);
        $user->givePermissionTo($permissions);

        Passport::actingAs($user);

        return $user->fresh();
    }
}
