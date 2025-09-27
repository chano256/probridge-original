<?php

namespace Tests\Feature;

use App\Models\HighSchool;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class HighSchoolTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testCanGetAllHighSchools()
    {
        HighSchool::factory()->times(2)->create();

        $response = $this->getJson(route('high.school.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getHighSchoolCollectionStructure());
    }

    public function testCanGetSingleHighSchool()
    {
        $school = HighSchool::factory()->create();

        $response = $this->getJson(route('high.school.show', $school->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleHighSchoolStructure());
    }

    public function testUserCanUpdateHighSchool()
    {
        $user = $this->login(['update high school']);

        $school = HighSchool::factory()->create(['user_id' => $user->id]);

        $data = HighSchool::factory()->withBio($school->id)->make(['school_id' => $school->id])->toArray();
        $data['name'] = $school->user->name;
        $response = $this->patchJson(route('high.school.update', $school->id), $data);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleHighSchoolStructure());
    }

    public function testUnPermittedUserCannotUpdateHighSchool()
    {
        $this->login();

        $school = HighSchool::factory()->create();

        $data = HighSchool::factory()->make()->toArray();
        $response = $this->patchJson(route('high.school.update', $school->id), $data);
        $response->assertStatus(403);
    }

    public function testUserCanDeleteHighSchool()
    {
        $user = $this->login(['delete high school']);

        $school = HighSchool::factory()->create(['user_id' => $user->id]);

        $response = $this->deleteJson(route('high.school.destroy', $school->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleHighSchoolStructure());
    }

    public function testUnPermittedUserCannotDeleteHighSchool()
    {
        $this->login();

        $school = HighSchool::factory()->create();

        $response = $this->deleteJson(route('high.school.destroy', $school->id));
        $response->assertStatus(403);
    }

    private function getHighSchoolCollectionStructure()
    {
        return [
            'data' => ['*' => $this->getSingleHighSchoolStructure()['data']],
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

    private function getSingleHighSchoolStructure()
    {
        return [
            'data' => [
                'user' => [
                    'email',
                    'name'
                ],
                'motto',
                'year_of_registration',
                'status',
                'mission',
                'vision',
                'about_us',
                //'no_of_students',
                //'students'
            ]
        ];
    }
}
