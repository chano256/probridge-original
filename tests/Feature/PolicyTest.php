<?php

namespace Tests\Feature;

use App\Models\Policy;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic feature test example.
     */
    public function testUserCanGetAllPolicies(): void
    {
        $this->login();

        Policy::factory()->count(3)->create();

        $response = $this->getJson(route('policy.index'));
        $response->assertStatus(200);
    }

    public function testUserCanGetSinglePolicy(): void
    {
        $this->login();

        $policy = Policy::factory()->create();

        $response = $this->getJson(route('policy.show', $policy->id));
        $response->assertStatus(200);
    }
    
    /**
     * A basic feature test example.
     */
    public function testUserCanAddPolicy(): void
    {
        $this->login();
        $policy = Policy::factory()->make()->toArray();
        $response = $this->postJson(route('policy.store'), $policy);

        $response->assertStatus(201);
    }
      
    /**
     * A basic feature test example.
     */
    public function testUserCanSuspendPolicy(): void
    {
        $this->login();
        $policy = Policy::factory()->create();
        $response = $this->deleteJson(route('policy.suspend', $policy->id));

        $this->assertDatabaseHas('policies',['id' => $policy->id]);

        $this->assertDatabaseMissing('policies',['id' => $policy->id, 'active' => true]);

        $response->assertStatus(200);
    }

        
    /**
     * A basic feature test example.
     */
    public function testUserCanActivatePolicy(): void
    {
        $this->login();
        $policy = Policy::factory()->inactive()->create();
        $response = $this->deleteJson(route('policy.activate', $policy->id));

        $this->assertDatabaseHas('policies',['id' => $policy->id]);

        $this->assertDatabaseMissing('policies',['id' => $policy->id, 'active' => false]);

        $response->assertStatus(200);
    }
}
