<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $permissions = [
            ['name' => 'create role', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update role', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete role', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'activate user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'deactivate user', 'guard_name' => 'api', 'group_name' => 'users'],
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate($p);
        }

        $roles = [
            ['name' => 'superadmin', 'guard_name' => 'api'],
            ['name' => 'administrator', 'guard_name' => 'api'],
            ['name' => 'admissions_officer', 'guard_name' => 'api'],
            ['name' => 'program_manager', 'guard_name' => 'api'],
            ['name' => 'financial_manager', 'guard_name' => 'api'],
            ['name' => 'support_staff', 'guard_name' => 'api'],
            ['name' => 'career_counselor', 'guard_name' => 'api'],
            ['name' => 'coordinator', 'guard_name' => 'api'],
        ];

        foreach ($roles as $r) {
            $role = Role::firstOrCreate($r);

            if ($role->name == 'superadmin') {
                $role->givePermissionTo(Permission::get());
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $permissions = [
            ['name' => 'create role', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update role', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete role', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'activate user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'deactivate user', 'guard_name' => 'api', 'group_name' => 'users'],
        ];

        foreach ($permissions as $p) {
            Permission::where($p)->delete();
        }

        $roles = [
            ['name' => 'superadmin', 'guard_name' => 'api'],
            ['name' => 'administrator', 'guard_name' => 'api'],
            ['name' => 'admissions_officer', 'guard_name' => 'api'],
            ['name' => 'program_manager', 'guard_name' => 'api'],
            ['name' => 'financial_manager', 'guard_name' => 'api'],
            ['name' => 'support_staff', 'guard_name' => 'api'],
            ['name' => 'career_counselor', 'guard_name' => 'api'],
            ['name' => 'coordinator', 'guard_name' => 'api'],
        ];

        foreach ($roles as $r) {
            Role::where($r)->delete();
        }
    }
};
