<?php

namespace Database\Seeders;

use App\Models\HighSchool;
use App\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HighSchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'name' => 'School Probridge',
            'email' => fake()->word().'probridge@gmail.com',
            'password' => Hash::make('P@ssword1234'),
            'primary_contact' => '256770836833',
            'user_types' => 'School',
        ];

        DB::beginTransaction();
        $user = User::firstOrCreate(['email' => $data['email']], $data);

        $data = [
            'user_id' => $user->id,
            'agent_id' => 1
        ];

        HighSchool::firstOrCreate(['user_id' => $user->id], $data);
        $user->givePermissionTo([
            "update high school",
            "update user"
        ]);
        
        DB::commit();

        if (HighSchool::count() < 2) {
            HighSchool::factory()->create();
        }
    }
}
