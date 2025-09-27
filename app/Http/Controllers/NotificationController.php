<?php

namespace App\Http\Controllers;

use App\Http\Resources\NotificationResource;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsRead(int $id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return new NotificationResource($notification);
    }

    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(env('PER_PAGE', 10));
        return NotificationResource::collection($notifications);
    }
}
