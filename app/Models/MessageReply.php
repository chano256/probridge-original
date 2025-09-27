<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class MessageReply extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\MessageReplyFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function replyingUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replying_user');
    }
}
