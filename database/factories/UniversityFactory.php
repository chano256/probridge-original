<?php

namespace Database\Factories;

use App\Models\AccreditationStatus;
use App\Models\AffiliatedBody;
use App\Models\Campus;
use App\Models\FacultyDepartment;
use App\Models\ReligiousAffiliation;
use App\Models\SchoolSpeciality;
use App\Models\University;
use App\Models\UniversityCode;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\University>
 */
class UniversityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::factory()->create(['user_types' => 'University']);
        $code = fake()->word;
        UniversityCode::create(["short_code" => $code, "full_name" => fake()->word]);

        return [
            'user_id' => $user->id,
            'code' => $code, //UniversityCode::factory()->create()->short_code,
            'year_of_establishment' => $this->faker->year(),
            'registration_number' => $this->faker->numberBetween(100, 11000),
            'deleted' => false,
            'mission' => $this->faker->text(190),
            'vision' => $this->faker->text(190),
            'about_us' => $this->faker->text(190),
            'motto' => $this->faker->sentence(),
            'number_of_annual_intake' => $this->faker->numberBetween(100,500)
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function withBio(): static
    {
        return $this->state(fn (array $attributes) => [
            "religious_affiliation" =>  ReligiousAffiliation::first()->name,
            "accreditation_status" => AccreditationStatus::first()->name,
            "affiliated_body" => AffiliatedBody::first()->name,
            "classification" => $this->faker->randomElement(['Public', 'Private']),
            "speciality" => SchoolSpeciality::first()->name,
            //"rank" => fake()->numberBetween(100,1000),
            "number_of_faculties" =>  $this->faker->numberBetween(10, 100),
            "website" => $this->faker->url()
        ]);
    }

    public function withCourses(): Factory
    {
        return $this->state(fn (array $attributes) => [
            "deleted" => false
        ])->afterCreating(function (University $uni) {
            $campuses = Campus::factory()->withFaculties()->count(3)->create(['university_id' => $uni->id]);
            foreach ($campuses as $campus) {
                FacultyDepartment::factory()->withCourses()->create(['faculty_id' => $campus->faculty->first()->id]);     
            }
        });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            "deleted" => true
        ]);
    }
}
