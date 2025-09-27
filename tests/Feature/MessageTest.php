<?php

namespace Tests\Unit;

use App\Models\Message;
use App\Models\MessageReply;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use DatabaseTransactions;
    /**
    * A basic unit test example.
    */
    public function test_unathenticated_user_cannot_send_message(): void
    {
        // create fake institution object to post
        $message =  Message::factory()->make()->toArray();
        $response = $this->postJson(route('message.store'), $message);
        $response->assertStatus(401);
    }

    /**
     * A basic unit test example.
     */
    public function test_can_send_message(): void
    {
        //login using passport
        $this->login();

        // create fake institution object to post
        $message =  Message::factory()->make()->toArray();

        $response = $this->postJson(route('message.store'), $message);
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getMessageStructure());
        $this->assertTrue(true);
    }

    /**
     * A basic unit test example.
     */
    public function test_can_list_messages(): void
    {
        //login using passport
        $this->login();

        // create fake institution object to post
        Message::factory()->count(3)->create();

        $params = [
            'sort' => 'desc',
            'per_page' => 12,
            'orderby' =>  'id'
        ];

        $response = $this->getJson(route('message.index'), $params);

        $response->assertStatus(200);
        $response->assertJsonStructure($this->getMessageCollectionStructure());
        $this->assertTrue(true);
    }

    /**
     * A basic unit test example.
     */
    public function test_can_get_single_Message_with_filters(): void
    {
        //login using passport
        $this->login();

        // create fake institution object to post
        $message =  Message::factory()->create();

        $filters = [
            'search' => $message->sender->name,
        ];

        $response = $this->getJson(route('message.show', $message), $filters);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getMessageStructure());
        $this->assertTrue(true);
    }

    /**
     * A basic unit test example.
     */
    public function test_can_update_Message(): void
    {
        //login using passport
        $this->login();

        // create fake institution object to post
        $message =  Message::factory()->create();
        $message_data =  Message::factory()->raw();

        $response = $this->patchJson(route('message.update', $message), $message_data);
        $res_json = json_decode($response->content());
        $this->assertSame($message_data['message_text'], $res_json->data->message_text);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getMessageStructure());
        $this->assertTrue(true);
    }

    /**
    * A basic unit test example.
    */
    public function test_can_delete_Message(): void
    {
        //login using passport
        $this->login();

        // create fake institution object to post
        $message =  Message::factory()->create();

        $response = $this->deleteJson(route('message.destroy', $message));
        $this->assertDatabaseHas(
            'messages',
            ['id' => $message->id, 'sender_id' => $message->sender_id,'receiver_id' => $message->receiver_id, 'deleted' => true]
        );
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getMessageStructure());
        $this->assertTrue(true);
    }

    /**
     * A basic unit test example.
     */
    public function test_can_reply_to_Message(): void
    {
        //login using passport
        $this->login();

        // create fake institution object to post
        $message =  Message::factory()->create();
        $message_data =  MessageReply::factory()->raw(['message_id' => $message->id]);

        $response = $this->patchJson(route('message.reply'), $message_data);
        //$res_json = json_decode($response->content());
        $response->assertStatus(201);
        $response->assertJsonStructure(
            [
                'data' => ["id","message_text","replying_user_name","reply_text","replied_at"]
            ]
        );
        $this->assertTrue(true);
    }



    protected function getMessageStructure()
    {

        return [
            'data' => ["id","receiver_name","chat_id","message_text","read_at","deleted"]
        ];
    }

    protected function getMessageCollectionStructure()
    {
        return ['data' => [0 =>  ["id","receiver_name","chat_id","message_text","read_at","deleted"]], 'meta' => [
            "current_page", "from", "last_page", "path",
            "per_page", "to", "total"
        ], 'links' => ["first", "last", "prev", "next"]];
    }

}
