<?php

namespace Tests\Feature;

use App\Models\Agent;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AgentTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testCanGetAllAgents()
    {
        Agent::factory()->times(2)->create();

        $response = $this->getJson(route('agents.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getAgentCollectionStructure());
    }

    public function testCanGetSingleAgent()
    {
        $agent = Agent::factory()->create();

        $response = $this->getJson(route('agents.show', $agent->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleAgentStructure());
    }

    public function testPermittedUserCanUpdateAgent()
    {
        $this->login(['update agent']);
        $agent = Agent::factory()->create();

        $data = Agent::factory()->withUser()->make()->toArray();
        $response = $this->patchJson(route('agents.update', $agent->id), $data);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleAgentStructure());
    }

    public function testUnpermittedUserCannotUpdateAgent()
    {
        $this->login();
        $agent = Agent::factory()->create();

        $data = Agent::factory()->make()->toArray();
        $response = $this->patchJson(route('agents.update', $agent->id), $data);
        $response->assertStatus(403);
    }

    public function testPermittedUserCanDeleteAgent()
    {
        $this->login(['delete agent']);
        $agent = Agent::factory()->create();

        $response = $this->deleteJson(route('agents.destroy', $agent->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleAgentStructure());
    }

    public function testUnpermittedUserCannotDeleteAgent()
    {
        $this->login();
        $agent = Agent::factory()->create();

        $response = $this->deleteJson(route('agents.destroy', $agent->id));
        $response->assertStatus(403);
    }

    private function getAgentCollectionStructure()
    {
        return [
            'data' => ['*' => $this->getSingleAgentStructure()['data']],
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

    private function getSingleAgentStructure()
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
