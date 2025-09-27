<?php

namespace Tests\Unit;

use App\Models\Log;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LogTest extends TestCase
{
    use DatabaseTransactions;
    
    /**
     * A basic unit test example.
     */
    public function test_can_list_logs(): void
    {
        //login using passport
        $this->login([]);

        // create fake institution object to post
        $logs = Log::factory()->count(3)->create();

        $params = [
            'sort' => 'desc',
            'per_page' => 12,
            'orderby' =>  'id',
            'search' => $logs->first()->message
        ];

        $response = $this->getJson(route('logs.index', $params));

        $response->assertStatus(200);
        $response->assertJsonStructure($this->getLogCollectionStructure());
        $this->assertTrue(true);
    }

    /**
     * A basic unit test example.
     */
    public function test_can_get_single_log_with_filters(): void
    {
        //login using passport
        $this->login([]);

        // create fake institution object to post
        $log =  Log::factory()->create();

        $filters = [
            'search' => $log->message,
            'per_page' => 1
        ];

        $response = $this->getJson(route('logs.show', $log), $filters);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getLogStructure());
        $this->assertTrue(true);
    }

    protected function getLogStructure()
    {
        return [
            'data' => ["id","level", "level_name","message"]
        ];
    }

    protected function getLogCollectionStructure()
    {
        return ['data' => [0 =>  ["id", "level", "level_name","message"]], 'meta' => [
            "current_page", "from", "last_page", "path",
            "per_page", "to", "total"
        ], 'links' => ["first", "last", "prev", "next"]];
    }
}
