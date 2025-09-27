<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic feature test example.
     */
    public function testUserCanCreateACourse(): void
    {
        $this->login(['create course']);

        $course = Course::factory()->make()->toArray();
        $response = $this->postJson(route('course.store'), $course);
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getCourseStructure());
    }

    public function testUnpermittedUserCannotCreateACourse(): void
    {
        $this->login();

        $course = Course::factory()->make()->toArray();
        $response = $this->postJson(route('course.store'), $course);
        $response->assertStatus(403);
    }

    /**
     * A basic feature test example.
     */
    public function testUserCanGetAllCourses(): void
    {
        $this->login();
        Course::factory()->count(3)->create();

        $response = $this->getJson(route('course.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getCourseCollectionStructure());
    }

        /**
     * A basic feature test example.
     */
    public function testUserCanGetFilteredCourses(): void
    {
        $this->login();

        $courses = Course::factory()->count(3)->create();
        
        $params = [
            'sort' => 'desc',
            'per_page' => 12,
            'orderby' =>  'id',
            'faculty_id' => $courses[0]['id']
        ];

        $response = $this->getJson(route('course.index', $params));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getCourseCollectionStructure());
    }

    /**
     * A basic feature test example.
     */
    public function testUserCanGetSingleCourse(): void
    {
        $this->login();

        $course = Course::factory()->create();
        $response = $this->getJson(route('course.show', $course->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getCourseStructure());
    }

    /**
     * A basic feature test example.
     */
    public function testUserCanUpdateACourse(): void
    {
        $this->login(['update course']);

        $course = Course::factory()->create();
        $data = Course::factory()->make()->toArray();
        $response = $this->patchJson(route('course.update', $course->id), $data);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getCourseStructure());
    }

    public function testUnpermittedUserCannotUpdateACourse(): void
    {
        $this->login();

        $course = Course::factory()->create();
        $data = Course::factory()->make()->toArray();
        $response = $this->patchJson(route('course.update', $course->id), $data);
        $response->assertStatus(403);
    }

    /**
     * A basic feature test example.
     */
    public function testUserCanDeleteACourse(): void
    {
        $this->login(['delete course']);

        $course = Course::factory()->create();
        $response = $this->deleteJson(route('course.destroy', $course->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getCourseStructure());

        $this->assertDatabaseHas('courses', ['id' => $course->id, 'deleted' => true]);
    }

    public function testUnpermittedUserCannotDeleteACourse(): void
    {
        $this->login();

        $course = Course::factory()->create();
        $response = $this->deleteJson(route('course.destroy', $course->id));
        $response->assertStatus(403);
    }

      /**
     * A basic test example.
     *
     * @return void
     */
    public function testCanGetSimilarCourses()
    {
        $this->login();

        $crs = Course::factory()->create();

        $crs2 = Course::factory()->create();
        
        $response = $this->getJson(route('course.similar', $crs->id));
        $response->assertStatus(200);
    }


    protected function getCourseCollectionStructure()
    {
        return [
            'data' => [
                '*' => $this->getCourseStructure()['data']
            ]
        ];
    }

    protected function getCourseStructure()
    {
        return [
            'data' => [
                'id',
                'name',
                'department',
                'level',
                'mode_of_study',
                'Tuition',
                'offers_bursaries',
                'offers_scholarships',
                'scholarship_details',
                'bursary_details',
                'shortname'
            ]
        ];
    }
}
