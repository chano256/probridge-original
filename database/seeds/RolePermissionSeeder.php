<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * Class RolePermissionSeeder.
 *
 * @see https://spatie.be/docs/laravel-permission/v5/basic-usage/multiple-guards
 *
 * @package App\Database\Seeds
 */
class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            ['name' => 'create role', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update role', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete role', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'activate user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'deactivate user', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create university', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update university', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete university', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create campus', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update campus', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete campus', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create faculty', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update faculty', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete faculty', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create department', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update department', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create high school', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update high school', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete high school', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create agent', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update agent', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete agent', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create student', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update student', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete student', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create scholarship', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update scholarship', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete scholarship', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create scholarship organization', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update scholarship organization', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete scholarship organization', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create scholarship eligibility', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update scholarship eligibility', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete scholarship eligibility', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create university gallery', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update university gallery', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete university gallery', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create school gallery', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update school gallery', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete school gallery', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'approve university application', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'reject university application', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'admit university application', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create agent gallery', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update agent gallery', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete agent gallery', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create course', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update course', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete course', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'create result', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'update result', 'guard_name' => 'api', 'group_name' => 'users'],
            ['name' => 'delete result', 'guard_name' => 'api', 'group_name' => 'users'],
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
}
