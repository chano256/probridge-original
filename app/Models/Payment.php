<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Payment extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;

    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id','processed','deleted'];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }
}
