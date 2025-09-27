<?php

namespace Database\Seeders;

use App\Models\Student;
use App\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'name' => 'Student Probridge',
            'email' => fake()->word().'probridge@gmail.com',
            'password' => Hash::make('P@ssword1234'),
            'primary_contact' => '256789236833',
            'user_types' => 'Student',
        ];

        DB::beginTransaction();
        $user = User::firstOrCreate(['email' => $data['email']], $data);

        $data = [
            'national_id' => uniqid("CF"),
            'user_id' => $user->id,
            'agent_id' => 1
        ];

        Student::firstOrCreate(['user_id' => $user->id], $data);
        $user->givePermissionTo([
            "update student",
            "update user",
            "create result",
            "update result",
            "delete result"
        ]);
        
        DB::commit();

        if (Student::count() < 2) {
            Student::factory()->create();
        }
    }
}
