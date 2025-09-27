<?php

namespace App\Http\Controllers;

use App\Mail\InviteUser;
use App\Models\Invite;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Mail;

class InviteController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);

        Mail::to($request->email)->send(new InviteUser());

        return new JsonResource(['message' => 'Invitation sent successfully']);
    }
}
