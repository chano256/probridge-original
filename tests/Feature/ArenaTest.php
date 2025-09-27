<?php

namespace Tests\Feature;

use App\Models\Arena;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ArenaTest extends TestCase
{
    use DatabaseTransactions;
    
    /**
    * A basic unit test example.
    */
    public function test_unathenticated_user_cannot_send_Arena(): void
    {
        // create fake institution object to post
        $Arena =  Arena::factory()->make()->toArray();
        $response = $this->postJson(route('arena.store'), $Arena);
        $response->assertStatus(401);
    }

    /**
     * A basic unit test example.
     */
    public function test_can_add_Arena(): void
    {
        //login using passport
        $this->login([]);

        // create fake institution object to post
        $Arena =  Arena::factory()->make()->toArray();

        $response = $this->postJson(route('arena.store'), $Arena);
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getArenaStructure());
        $this->assertTrue(true);
    }

    /**
     * A basic unit test example.
     */
    public function test_can_list_Arenas(): void
    {
        //login using passport
        $user = $this->login();

        // create fake institution object to post
        Arena::factory()->create(['user_id'=> $user->id]);

        $response = $this->getJson(route('arena.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getArenaStructure());
        $this->assertTrue(true);
    }

    /**
    * A basic unit test example.
    */
    public function test_can_get_single_Arena_with_filters(): void
    {
        //login using passport
        $this->login();

        // create fake institution object to post
        $Arena =  Arena::factory()->create();

        $filters = [
            'search' => $Arena->sender->name,
        ];

        $response = $this->getJson(route('arena.show', $Arena), $filters);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getArenaStructure());
        $this->assertTrue(true);
    }

    /**
     * A basic unit test example.
     */
    public function test_can_update_Arena(): void
    {
        //login using passport
        $this->login();

        // create fake institution object to post
        $Arena =  Arena::factory()->create();
        $Arena_data =  Arena::factory()->raw();

        $response = $this->patchJson(route('arena.update', $Arena), $Arena_data);
        $res_json = json_decode($response->content());
        $this->assertSame($Arena_data['Arena_text'], $res_json->data->Arena_text);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getArenaStructure());
        $this->assertTrue(true);
    }

    /**
    * A basic unit test example.
    */
    public function test_can_delete_Arena(): void
    {
        //login using passport
        $this->login();

        // create fake institution object to post
        $Arena =  Arena::factory()->create();

        $response = $this->deleteJson(route('arena.destroy', $Arena));
        $this->assertDatabaseHas(
            'arenas',
            ['id' => $Arena->id, 'deleted' => true]
        );
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getArenaStructure());
        $this->assertTrue(true);
    }

    /**
    * A basic unit test example.
    */
    public function test_can_add_items_to_Arena(): void
    {
        //login using passport
        $user = $this->login([]);

        // create active arena
        $arena1 =Arena::factory()->create();

        $arena2 = Arena::factory()->create(['user_id' => $user->id]);
        $arena2->completed = true;
        $arena2->save();
        $arena2->refresh();
        sleep(3);

        $arena = Arena::factory()->create(['user_id' => $user->id]);

        $type = 'high_school';  //fake()->randomElement(['high_school', 'agent', 'university', 'student', 'scholarship']);

        //arena data to post
        $Arena_data =  Arena::factory()->raw(['user_id' => $user->id]);


        //array_merge($Arena_data['universities'], $arena->highschools()->pluck('id')->toArray());

        $response = $this->patchJson(route('arena.item.add', $type), $Arena_data);

        //$res_json = json_decode($response->content());

        $this->assertEquals(Arena::active()->count(), 1);

        $this->assertDatabaseHas(
            'arenas', 
            [
                'id' =>$arena1->id ,
                'high_schools' => json_encode($arena1->high_schools)
            ]
        );

        $this->assertDatabaseHas(
            'arenas', 
            [
                'id' =>$arena->id ,
                'user_id' => $user->id, 
                'high_schools' => json_encode(array_merge($Arena_data['high_schools'],$arena->high_schools))
            ]
        );

        $response->assertStatus(200);
        $response->assertJsonStructure($this->getArenaStructure());
        $this->assertTrue(true);
    }

    /**
    * A basic unit test example.
    */
    public function test_creates_new_arena_if_not_existing(): void
    {
        //login using passport
        $user = $this->login([]);

        // create active arena
        $arena1 =Arena::factory()->create();


        $type = 'high_school';  //fake()->randomElement(['high_school', 'agent', 'university', 'student', 'scholarship']);

        //arena data to post
        $Arena_data =  Arena::factory()->raw(['user_id' => $user->id]);


        //array_merge($Arena_data['universities'], $arena->highschools()->pluck('id')->toArray());

        $response = $this->patchJson(route('arena.item.add', $type), $Arena_data);

        //$res_json = json_decode($response->content());

        $this->assertEquals(Arena::active()->count(), 1);

        $this->assertDatabaseHas(
            'arenas', 
            [
                'id' =>$arena1->id ,
                'high_schools' => json_encode($arena1->high_schools)
            ]
        );

        $this->assertDatabaseHas(
            'arenas', 
            [
                'user_id' => $user->id, 
                'high_schools' => json_encode($Arena_data['high_schools'])
            ]
        );

        $response->assertStatus(201);
        $response->assertJsonStructure($this->getArenaStructure());
        $this->assertTrue(true);
    }

        /**
    * A basic unit test example.
    */
    public function test_can_remove_items_from_active_Arena(): void
    {
        //login using passport
        $user = $this->login([]);

        // create active arena
        $arena1 =Arena::factory()->create(['user_id' => $user->id]);

        $type = 'high_school'; 

        $response = $this->patchJson(route('arena.item.remove', $type), $arena1->toArray());

        $this->assertEquals(Arena::active()->count(), 1);

        $this->assertDatabaseHas(
            'arenas', 
            [
                'id' =>$arena1->id ,
                'high_schools' => []
            ]
        );

        $response->assertStatus(200);
        $response->assertJsonStructure($this->getArenaStructure());
        $this->assertTrue(true);
    }




    protected function getArenaStructure()
    {

        return [
            'data' => ["id","user","universities","students","agents","scholarships", "high_schools"]
        ];
    }

    protected function getArenaCollectionStructure()
    {
        return ['data' => [0 =>  ["id","user","universities","students","agents","scholarships", "high_schools"]], 'meta' => [
            "current_page", "from", "last_page", "path",
            "per_page", "to", "total"
        ], 'links' => ["first", "last", "prev", "next"]];
    }
}
