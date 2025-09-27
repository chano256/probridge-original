<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\FacultyDepartment;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FacultyTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic feature test example.
     */
    public function testUserCanCreateFaculty(): void
    {
        $this->login(['create faculty']);

        $faculty = Faculty::factory()->make()->toArray();
        $response = $this->postJson(route('faculty.store'), $faculty);
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getFacultyStructure());
    }

    public function testUnPermittedUserCannotCreateFaculty(): void
    {
        $this->login();

        $faculty = Faculty::factory()->make()->toArray();
        $response = $this->postJson(route('faculty.store'), $faculty);
        $response->assertStatus(403);
    }

    public function testUserCanGetAllFaculties(): void
    {
        $this->login();

        Faculty::factory()->times(3)->create();

        $response = $this->getJson(route('faculty.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getFacultyCollectionStructure());
    }

    public function testUserCanGetSingleFaculty(): void
    {
        $this->login();

        $faculty = Faculty::factory()->create();
        $response = $this->getJson(route('faculty.show', $faculty->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getFacultyStructure());
    }

    public function testUserCanUpdateFaculty(): void
    {
        $this->login(['update faculty']);

        $faculty = Faculty::factory()->create();
        $data = Faculty::factory()->make()->toArray();
        $response = $this->patchJson(route('faculty.update', $faculty->id), $data);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getFacultyStructure());
    }

    public function testUnPermittedUserCannotUpdateFaculty(): void
    {
        $this->login();

        $faculty = Faculty::factory()->create();
        $data = Faculty::factory()->make()->toArray();
        $response = $this->patchJson(route('faculty.update', $faculty->id), $data);
        $response->assertStatus(403);
    }

    public function testUserCanDeleteFaculty(): void
    {
        $this->login(['delete faculty']);

        $faculty = Faculty::factory()->create();
        $response = $this->deleteJson(route('faculty.destroy', $faculty->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getFacultyStructure());
    }

    public function testUnPermittedUserCannotDeleteFaculty(): void
    {
        $this->login();

        $faculty = Faculty::factory()->create();
        $response = $this->deleteJson(route('faculty.destroy', $faculty->id));
        $response->assertStatus(403);
    }

    /**
     * A basic feature test example.
     */
    public function testUserCanCreateFacultyDepartment(): void
    {
        $this->login(['create department']);

        $department = FacultyDepartment::factory()->make()->toArray();
        $response = $this->postJson(route('department.store', $department));
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getFacultyDepartmentStructure());
    }

    public function testUnPermittedUserCannotCreateFacultyDepartment(): void
    {
        $this->login();

        $department = FacultyDepartment::factory()->make()->toArray();
        $response = $this->postJson(route('department.store', $department));
        $response->assertStatus(403);
    }

    public function testUserCanUpdateFacultyDepartment(): void
    {
        $this->login(['update department']);

        $department = FacultyDepartment::factory()->create();
        $data = FacultyDepartment::factory()->make()->toArray();
        $response = $this->patchJson(route('department.update', $department->id), $data);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getFacultyDepartmentStructure());
    }

    public function testUnPermittedUserCannotUpdateFacultyDepartment(): void
    {
        $this->login();

        $department = FacultyDepartment::factory()->create();
        $data = FacultyDepartment::factory()->make()->toArray();
        $response = $this->patchJson(route('department.update', $department->id), $data);
        $response->assertStatus(403);
    }

    public function testUserCanGetSingleFacultyDepartment(): void
    {
        $this->login();

        $department = FacultyDepartment::factory()->create();
        $response = $this->getJson(route('department.show', $department->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getFacultyDepartmentStructure());
    }

    public function testUserCanGetAllFacultyDepartments(): void
    {
        $this->login();

        FacultyDepartment::factory()->times(3)->create();
        $response = $this->getJson(route('department.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getFacultyDepartmentCollectionStructure());
    }

    protected function getFacultyDepartmentStructure(): array
    {
        return [
            'data' => [
                'id',
                'name',
                'faculty',
            ]
        ];
    }

    protected function getFacultyDepartmentCollectionStructure(): array
    {
        return [
            'data' => ['*' => $this->getFacultyDepartmentStructure()['data']]
        ];
    }

    protected function getFacultyCollectionStructure()
    {
        return [
            'data' => [
                '*' => $this->getFacultyStructure()['data']
            ]
        ];
    }

    private function getFacultyStructure()
    {
        return [
            'data' => [
                'id',
                'accredited_school',
                'campus'
            ]
        ];
    }
}
