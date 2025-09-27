<?php

namespace Database\Factories;

use App\Models\Agent;
use App\Models\HighSchool;
use App\Models\Scholarship;
use App\Models\Student;
use App\Models\University;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Arena>
 */
class ArenaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::factory()->create();
        $universities = University::factory()->count(3)->create();
        $scholarships = Scholarship::factory()->count(3)->create();
        $students = Student::factory()->count(3)->create();
        $high_schools = HighSchool::factory()->count(3)->create();
        $agents = Agent::factory()->count(3)->create();
        return [
            'universities' => $universities->pluck('id')->toArray(),
            'high_schools' => $high_schools->pluck('id')->toArray(),
            'agents' => $agents->pluck('id')->toArray(),
            'scholarships' => $scholarships->pluck('id')->toArray(),
            'students' => $students->pluck('id')->toArray(),
            'user_id' => $user->id,
        ];
    }
}
