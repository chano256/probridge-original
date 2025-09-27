<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;

class Message extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\MessageFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function replies(): HasMany
    {
        return $this->hasMany(MessageReply::class);
    }

    public function sender(): BelongsTo
    {
        return $this->BelongsTo(User::class, 'sender_id');
    }
    public function receiver(): BelongsTo
    {
        return $this->BelongsTo(User::class, 'receiver_id');
    }

    public function chat(): HasMany
    {
        return $this->hasMany(Chat::class, 'started_by');
    }

    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }
}
