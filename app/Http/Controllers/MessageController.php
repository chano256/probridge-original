<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessageReplyRequest;
use App\Http\Requests\MessageRequest;
use App\Http\Resources\MessageReplyResource;
use App\Http\Resources\MessageResource;
use App\Models\Chat;
use App\Models\Message;
use App\Models\MessageReply;
use App\Notifications\NewMessageNotification;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = Message::active();

        if ($request->has("sender_id")) {
            $builder->where('sender_id', $request->input("sender_id"));
        }

        if ($request->has("receiver_id")) {
            $builder->where('receiver_id', $request->input("receiver_id"));
        }

        if (isset($request->search)) {
            $builder = Message::search($request->search)->constrain($builder);
        }

        $universities = $builder->orderBy($order_column, $sort)->paginate($per_page);

        if ($request->has("receiver_id") && $request->has("sender_id")) {
            $universities  = $builder->get();
        }

        return MessageResource::collection($universities);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MessageRequest $request)
    {
        $data = $request->validated();
        $chat_id = $data['chat_id'] ?? null;
        if (!isset($chat_id)) {
            $chat_id = Chat::create(['started_by' => Auth::user()->id ])->id;
        }

        $data['chat_id'] = $chat_id;
        $data['sender_id'] = Auth::user()->id;

        DB::beginTransaction();

        $msg = Message::create($data);

        $receiver = User::findOrFail($data['receiver_id']);
        $receiver->notify(new NewMessageNotification($msg));

        DB::commit();

        return new MessageResource($msg);
    }

    /**
     * Display the specified resource.
     */
    public function show(Message $message)
    {
        $message_obj = Message::findOrFail($message->id);
        return new MessageResource($message_obj);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MessageRequest $request, Message $message)
    {
        $data = $request->validated();

        $message_obj = Message::findOrFail($message->id);

        DB::beginTransaction();
        $message_obj->update($data);
        DB::commit();

        return new MessageResource($message_obj);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Message $message)
    {
        $msg_obj = Message::findOrFail($message->id);
        $msg_obj->update(['deleted' => true]);
        return new MessageResource($msg_obj);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function reply(MessageReplyRequest $request)
    {
        $data = $request->validated();
        $data['replying_user'] = Auth::user()->id;

        $msg_obj = MessageReply::create($data);
        return new MessageReplyResource($msg_obj);
    }

    public function markAsRead(Message $message)
    {
        $msg_obj = Message::findOrFail($message->id);
        $msg_obj->update(['read_at' => now()]);

        return new MessageResource($msg_obj);
    }
}
