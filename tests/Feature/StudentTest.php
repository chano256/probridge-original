<?php

namespace Tests\Feature;

use App\Models\PrimarySevenResults;
use App\Models\SeniorFourResults;
use App\Models\SeniorSixResults;
use App\Models\Student;
use App\Models\StudentCareerChoice;
use App\Models\UniversityApplicationRequirement;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic feature test example.
     */
    public function testUserCanGetAllStudents(): void
    {
        $this->login();

        $response = $this->getJson(route('student.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getStudentCollectionStructure());
    }

    public function testUserCanGetSingleStudent(): void
    {
        $this->login();

        $student = Student::factory()->create();

        $response = $this->getJson(route('student.show', $student->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleStudentStructure());
    }
    
    /**
     * A basic feature test example.
     */
    public function testUserCanAddStudentCareerChoice(): void
    {
        $this->login();
        $choice = StudentCareerChoice::factory()->make()->toArray();
        $response = $this->postJson(route('student.choice.store'), $choice);

        $response->assertStatus(201);
    }
      
    /**
     * A basic feature test example.
     */
    public function testUserCanGetStudentCareerChoices(): void
    {
        $this->login();
        $choice = StudentCareerChoice::factory()->create();
        $response = $this->getJson(route('student.choice.show', $choice->student));

        $response->assertStatus(200);
    }

      /**
     * A basic feature test example.
     */
    public function testUserCanDeleteStudentCareerChoice(): void
    {
        $this->login();
        $choice = StudentCareerChoice::factory()->create();
        $response = $this->deleteJson(route('student.choice.destroy', $choice->id));

        $this->assertDatabaseMissing('student_career_choices',['id' => $choice->id]);

        $response->assertStatus(200);
    }

          /**
     * A basic feature test example.
     */
    public function testUserCanMatchWithUniversity(): void
    {
        $this->login();
        $choice = StudentCareerChoice::factory()->create();

        UniversityApplicationRequirement::factory()->create(['university_id' => $choice->university_id]);
        SeniorFourResults::factory()->create(['student_id' => $choice->student_id]);
        SeniorSixResults::factory()->create(['student_id' => $choice->student_id]);
        PrimarySevenResults::factory()->create(['student_id' => $choice->student_id]);

        $response = $this->postJson(route('student.match', [$choice->student, $choice->university]));
        $response->assertStatus(200);
    }

    private function getStudentCollectionStructure()
    {
        return [
            'data' => ['*' => $this->getSingleStudentStructure()['data']],
            'links' => [
                'first',
                'last',
                'prev',
                'next'
            ],
            'meta' => [
                'current_page',
                'from',
                'last_page',
                'path',
                'per_page',
                'to',
                'total'
            ]
        ];
    }

    private function getSingleStudentStructure()
    {
        return [
            'data' => [
                'status',
                'user' => [
                    'email',
                    'name'
                ],
                'gender'
            ]
        ];
    }
}
