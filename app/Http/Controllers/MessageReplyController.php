<?php

namespace App\Http\Controllers;

use App\Http\Resources\MessageReplyResource;
use App\Models\MessageReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class MessageReplyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = MessageReply::active();

        if ($request->has("sender_id")) {
            $builder->where('sender_id', $request->input("sender_id"));
        }

        if ($request->has("receiver_id")) {
            $builder->where('receiver_id', $request->input("receiver_id"));
        }

        if (isset($request->search)) {
            $builder = MessageReply::search($request->search)->constrain($builder);
        }

        $universities = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return MessageReplyResource::collection($universities);
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(MessageReply $messageReply)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MessageReply $messageReply)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MessageReply $messageReply)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MessageReply $messageReply)
    {
        //
    }
}
