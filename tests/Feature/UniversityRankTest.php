<?php

namespace Tests\Feature;

use App\Models\UniversityRank;
use Tests\TestCase;

class UniversityRankTest extends TestCase
{
      /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanGetAllUniversityRanks()
    {
        $this->login();
        UniversityRank::factory()->count(3)->create();

        $params = [
            'sort' => 'desc',
            'per_page' => 12,
            'orderby' =>  'id'
        ];

        $response = $this->getJson(route('university.rank.index'), $params);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getUniversityRankCollectionStructure());
    }

     /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCreateUniversityRank()
    {
        $this->login();
        $university = UniversityRank::factory()->raw();

        $response = $this->post(route('university.rank.store', $university));
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getSingleUniversityRankStructure());
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanGetAUniversityRank()
    {
        $this->login();
        $university = UniversityRank::factory()->create();

        $response = $this->getJson(route('university.rank.show', $university->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleUniversityRankStructure());
    }

    public function testPermittedUserCanUpdateAUniversityRank()
    {
        $this->login();

        $university = UniversityRank::factory()->create();

        $data = UniversityRank::factory()->make()->toArray();

        $response = $this->patchJson(route('university.rank.update', $university->id), $data);
        $response->assertStatus(200);
        
        $response->assertJsonStructure($this->getSingleUniversityRankStructure());
    }

    public function testUnpermittedUserCannotUpdateAUniversity()
    {
        $user = $this->login();

        $university = UniversityRank::factory()->create(['user_id' => $user->id]);

        $data = UniversityRank::factory()->make()->toArray();
        $response = $this->patchJson(route('university.rank.update', $university->id), $data);
        $response->assertStatus(403);
    }

    public function testPermittedUserCanDeleteAUniversity()
    {
        $user = $this->login([]);

        $university = UniversityRank::factory()->create();

        $response = $this->deleteJson(route('university.rank.destroy', $university->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleUniversityRankStructure());
    }

    public function testUnpermittedUserCannotDeleteAUniversity()
    {
        $user = $this->login();

        $university = UniversityRank::factory()->create();

        $response = $this->deleteJson(route('university.rank.destroy', $university->id));
        $response->assertStatus(403);
    }

    private function getSingleUniversityRankStructure()
    {
        return [
            'data' => [
                'id',
                'code',
                'rank',
            ]
        ];
    }

    private function getUniversityRankCollectionStructure()
    {
        return [
            'data' => ['*' => $this->getSingleUniversityRankStructure()['data']]
        ];
    }
}
