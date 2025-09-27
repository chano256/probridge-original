<?php

namespace Database\Factories;

use App\Models\AccreditationStatus;
use App\Models\AffiliatedBody;
use App\Models\ReligiousAffiliation;
use App\Models\SchoolSpeciality;
use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UniversityBio>
 */
class UniversityBioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "university_id" => University::factory(['code' => fake()->word()])->create()->id,
            "religious_affiliation" =>  ReligiousAffiliation::first()->id,
            "accreditation_status" => AccreditationStatus::first()->name,
            "affiliated_body" => AffiliatedBody::first()->name,
            "classification" => fake()->randomElement(["Public","Private"]),
            "speciality" => SchoolSpeciality::first()->name,
            "rank" =>  120,
            "number_of_faculties" => 50,
            "website" => null
        ];
    }
}
