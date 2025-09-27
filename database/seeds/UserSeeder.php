<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\HighSchool;
use App\Models\Student;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::firstOrCreate(
            ['email' => 'probridge@gmail.com'],
            [
                'name' => 'Probridge',
                'primary_contact' => '256770836807',
                'status' => 'active',
                'password' => Hash::make('P@ssword1234'),
            ]
        );

        $user->assignRole('superadmin');

        $this->call(AgentSeeder::class);
        $this->call(StudentSeeder::class);
        $this->call(HighSchoolSeeder::class);
        $this->call(UniversitySeeder::class);

        // add student to existing agent
        $agent = Agent::first();
        if (!Student::whereAgentId($agent->id)->exists()) {
            Student::factory()->create(['agent_id' => $agent->id]);
        }

        // add student to existing high school
        $high_school = HighSchool::first();
        if (!Student::whereSchoolId($high_school->id)->exists()) {
            Student::factory()->create(['school_id' => $high_school->id]);
        }
    }
}
