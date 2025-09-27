<?php

namespace Tests\Unit;

use App\Models\Campus;
use App\Models\University;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CampusTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic unit test example.
     */
    public function testPermittedUserCanCreateCampus(): void
    {
        $this->login(['create campus']);

        $campus = Campus::factory()->make();
        $response = $this->postJson(route('campus.store'), $campus->toArray());
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getCampusStructure());
    }

    public function testUnpermittedUserCannotCreateCampus(): void
    {
        $this->login();

        $campus = Campus::factory()->make();
        $response = $this->postJson(route('campus.store'), $campus->toArray());
        $response->assertStatus(403);
    }

    public function testUnathenticatedUserCannotCreateCampus(): void
    {
        $campus = Campus::factory()->make();
        $response = $this->postJson(route('campus.store'), $campus->toArray());
        $response->assertStatus(401);
    }

    public function testPermittedUserCanGetAllCampuses(): void
    {
        $this->login();

        $response = $this->getJson(route('campus.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => $this->getCampusStructure()['data']
            ]
        ]);
    }

    public function testPermittedUserCanGetSingleCampus(): void
    {
        $this->login();

        $university = University::factory()->create();
        $campus = Campus::factory()->create(['university_id' => $university->id]);

        $response = $this->getJson(route('campus.show', $campus->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getCampusStructure());
    }

    public function testUnathenticatedUserCannotGetSingleCampus(): void
    {
        $campus = Campus::factory()->create();
        $response = $this->getJson(route('campus.show', $campus->id));
        $response->assertStatus(401);
    }

    public function testPermittedUserCanUpdateCampus(): void
    {
        $this->login(['update campus']);

        $campus = Campus::factory()->create();

        $data = Campus::factory()->make()->toArray();
        $response = $this->patchJson(route('campus.update', $campus->id), $data);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getCampusStructure());
    }

    public function testUnathenticatedUserCannotUpdateCampus(): void
    {
        $campus = Campus::factory()->create();
        $response = $this->patchJson(route('campus.update', $campus->id), []);
        $response->assertStatus(401);
    }

    public function testPermittedUserCanDeleteCampus(): void
    {
        $this->login(['delete campus']);

        $campus = Campus::factory()->create();
        $response = $this->deleteJson(route('campus.destroy', $campus->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getCampusStructure());

        $this->assertDatabaseHas('campuses', ['id' => $campus->id, 'deleted' => true]);
    }

    public function testUnathenticatedUserCannotDeleteCampus(): void
    {
        $campus = Campus::factory()->create();
        $response = $this->deleteJson(route('campus.destroy', $campus->id));
        $response->assertStatus(401);
    }

    private function getCampusStructure(): array
    {
        return [
            'data' => [
                'id',
                'name',
                'university' => [
                    'id',
                    'name'
                ],
                'motto',
                'description',
                'year_of_establishment',
                'religious_affiliation',
                'accreditation_status',
                'affiliated_body',
                'classification',
                'speciality',
                'rank',
                'population',
                'intake_number',
                'lot_number',
                'address',
                'logo'
            ]
        ];
    }
}
