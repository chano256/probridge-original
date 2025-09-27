<?php

namespace Tests\Feature;

use App\Models\ApplicationDocument;
use App\Models\UniversityApplication;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class UniversityApplicationTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInUserCanCreateUniversityApplication()
    {
        $this->login();

        $application = UniversityApplication::factory()->make()->toArray();
        $application['documents'] = [[
            'type' => 'ID',
            'file' => UploadedFile::fake()->create('test.pdf', 50, 'application/pdf'),
        ]];

        $response = $this->postJson(route('universities.applications.store'), $application);
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getSingleUniversityApplicationStructure());
    }

    public function testUserCanGetAllUniversityApplications()
    {
        $this->login();

        ApplicationDocument::factory()->create();

        $response = $this->getJson(route('universities.applications.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getUniversityApplicationCollectionStructure());
    }

    public function testUserCanGetSingleUniversityApplication()
    {
        $this->login();

        $application = UniversityApplication::factory()->create();

        $response = $this->getJson(route('universities.applications.show', $application->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleUniversityApplicationStructure());
    }

    public function testPermittedUserCanApproveUniversityApplication()
    {
        $this->login(['approve university application']);

        $application = UniversityApplication::factory()->pending()->create();

        $response = $this->patchJson(route('universities.applications.approve', $application->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleUniversityApplicationStructure());
    }

    public function testPermittedUserCanRejectUniversityApplication()
    {
        $this->login(['reject university application']);

        $application = UniversityApplication::factory()->pending()->create();

        $response = $this->patchJson(route('universities.applications.reject', $application->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleUniversityApplicationStructure());
    }

    private function getSingleUniversityApplicationStructure()
    {
        return [
            'data' => [
                'id',
                'student_id',
                'university_id',
                'intake_period',
                'student_category',
                'grade_points',
                'documents',
                'created_at',
                'updated_at'
            ]
        ];
    }

    private function getUniversityApplicationCollectionStructure()
    {
        return [
            'data' => ['*' => $this->getSingleUniversityApplicationStructure()['data']]
        ];
    }
}
