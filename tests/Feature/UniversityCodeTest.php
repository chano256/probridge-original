<?php

namespace Tests\Feature;

use App\Models\UniversityCode;
use Tests\TestCase;

class UniversityCodeTest extends TestCase
{
      /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanGetAllUniversityCodes()
    {
        $this->login();
        UniversityCode::factory()->count(3)->create();

        $params = [
            'sort' => 'desc',
            'per_page' => 12,
            'orderby' =>  'id'
        ];

        $response = $this->getJson(route('university.code.index'), $params);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getUniversityCodeCollectionStructure());
    }

    public function testPermittedUserCanStoreUniversityCode()
    {
        $this->login();

        $data = UniversityCode::factory()->make()->toArray();

        $response = $this->postJson(route('university.code.store'), $data);
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getSingleUniversityCodeStructure());
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanGetAUniversityCode()
    {
        $this->login();
        $UniversityCode = UniversityCode::factory()->create();

        $filters = [
            'search' => $UniversityCode->user->name,
            'code' => $UniversityCode->code
        ];
        
        $response = $this->getJson(route('university.code.show', $UniversityCode->id), $filters);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleUniversityCodeStructure());
    }

    public function testPermittedUserCanUpdateAUniversityCode()
    {
        $user = $this->login();

        $UniversityCode = UniversityCode::factory()->create();

        $data = UniversityCode::factory()->make()->toArray();
        $response = $this->patchJson(route('university.code.update', $UniversityCode->id), $data);
        $response->assertStatus(200);
       
        $response->assertJsonStructure($this->getSingleUniversityCodeStructure());
    }

    public function testUnpermittedUserCannotUpdateAUniversityCode()
    {
        $user = $this->login();

        $UniversityCode = UniversityCode::factory()->create();

        $data = UniversityCode::factory()->make()->toArray();
        $response = $this->patchJson(route('university.code.update', $UniversityCode->id), $data);
        $response->assertStatus(403);
    }

    public function testPermittedUserCanDeleteAUniversityCode()
    {
        $user = $this->login();

        $UniversityCode = UniversityCode::factory()->create();

        $response = $this->deleteJson(route('university.code.destroy', $UniversityCode->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleUniversityCodeStructure());
    }

    public function testUnpermittedUserCannotDeleteAUniversityCode()
    {
        $user = $this->login();

        $UniversityCode = UniversityCode::factory()->create();

        $response = $this->deleteJson(route('university.code.destroy', $UniversityCode->id));
        $response->assertStatus(403);
    }

    private function getSingleUniversityCodeStructure()
    {
        return [
            'data' => [
                'id',
                'short_code',
                'full_name',
            ]
        ];
    }

    private function getUniversityCodeCollectionStructure()
    {
        return [
            'data' => ['*' => $this->getSingleUniversityCodeStructure()['data']]
        ];
    }
}
