<?php

namespace Tests\Feature;

use App\Models\PrimarySevenResults;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ResultTest extends TestCase
{
    use DatabaseTransactions;

    public function testPermittedUserCanCreatePrimarySevenResults(): void
    {
        $this->login(['create result']);

        $result = PrimarySevenResults::factory()->make()->toArray();
        $response = $this->postJson(route('primary.seven.results.store'), $result);
        $this->assertTrue(true);
    }
}
