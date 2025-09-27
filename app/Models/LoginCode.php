<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code',
        'session_token',
    ];

    public function scopeNotUsed($query)
    {
        return $query->whereUsed(false);
    }

    public function scopeUsed($query)
    {
        return $query->whereUsed(true);
    }

    public function isExpired()
    {
        $expire_in = config('auth.two_factor_expire_minutes');
        return $this->created_at->addMinutes($expire_in)->lessThan(now());
    }
}
