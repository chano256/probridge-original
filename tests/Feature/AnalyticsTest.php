<?php

namespace Tests\Feature;

use App\Models\StudentDrop;
use App\Models\SystemMetric;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    Use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_can_get_metrics(): void
    {
        $this->login();

        // create fake metrics
        SystemMetric::factory()->count(5)->create(['metric_type' => 'userEngagement']);

        $response = $this->getJson(route('analytics.index', 'userEngagement'));

        $response->assertStatus(200);
        $this->assertTrue(true);
    }

      /**
     * A basic feature test example.
     */
    public function test_can_get_student_drop_metrics(): void
    {
        $this->login();

        $dt1 = StudentDrop::factory()->create();
        StudentDrop::factory()->count(5)->create(['student_id' => $dt1->student_id]);

        // create fake metrics
        SystemMetric::factory()->count(5)->create(['metric_type' => 'studentDropOutRate']);

        $response = $this->getJson(route('analytics.index', 'studentDropOutRate'));

        $response->assertStatus(200);
        $this->assertTrue(true);
    }

     /**
     * A basic feature test example.
     */
    public function test_can_add_metrics(): void
    {
        //login using passport
        $this->login();

        // create fake metrics
        $metric_data =  SystemMetric::factory()->raw(['metric_type' => 'userEngagement']);

        $response = $this->postJson(route('analytics.store'), $metric_data);

        $response->assertStatus(201);
    }

     /**
     * A basic feature test example.
     */
    public function test_aborts_if_metrics_type_not_allowed(): void
    {
        //login using passport
        $this->login();

        // create fake metrics
        $metric_data =  SystemMetric::factory()->raw(['metric_type' => 'userFeedback']);

        $response = $this->postJson(route('analytics.store'), $metric_data);
        $response->assertStatus(422);
    }
}
