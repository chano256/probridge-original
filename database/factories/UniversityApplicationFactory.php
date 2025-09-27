<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\UniversityApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UniversityApplication>
 */
class UniversityApplicationFactory extends Factory
{
    protected $model = UniversityApplication::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $student = Student::find(1);
        
        return [
            'student_id' => 5,
            'university_id' =>1,
            'intake_period' => fake()->randomElement(['May', 'September', 'January']),
            //'student_category' => fake()->randomElement(['International', 'Local', 'Refugee']),
            //'grade_points' => fake()->randomFloat(2, 1, 100),
            'status' => 'approved',
            'submitted_by' => $student->user_id,
            "amount_to_pay" => fake()->numberBetween(10000,20000000),
            "balance" => fake()->numberBetween(1000,50000),
            "payment_ref_number" => uniqid("TXN"),
            "course_id" => 1 //Course::factory()->create()->id
        ];
    }

    public function pending()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'pending'
            ];
        });
    }

    public function rejected()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'rejected'
            ];
        });
    }

    public function configure()
    {
        return $this->afterMaking(function (UniversityApplication $application) {
            // $application->setRelation(
            //     'documents',
            //     ApplicationDocument::factory()->make()
            // );
            // $application->documents = [
            //     [
            //         'type' => 'ID',
            //         'file' => UploadedFile::fake()->create('test.pdf', 50, 'application/pdf'),
            //     ],
            //     [
            //         'type' => 'transcript',
            //         'file' => UploadedFile::fake()->create('test.pdf', 50, 'application/pdf'),
            //     ]
            // ];
        });
    }
}
