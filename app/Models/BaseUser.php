<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Redactors\RightRedactor;

class BaseUser extends Model implements Auditable
{
    use HasFactory;
    use Notifiable;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'primary_contact',
        'secondary_contact',
        'photo',
        'user_types',
        'parent_id',
        'current_address',
        'home_address',
        'gender',
        'date_of_birth'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ['password'];

    protected $guarded = ['id','password'];

    /**
     * Don't show password in audit logs
     *
     * @var array
     */
    protected $attributeModifiers = [
        'password' => RightRedactor::class,
        'username' => RightRedactor::class
    ];

    public function getFullyAuthenticatedAttribute($value)
    {
        return $value == 1; // 1 if they are fully authenticated
    }

    public function loginCode()
    {
        return $this->hasMany(LoginCode::class, 'user_id', 'id');
    }

    public function getActiveAttribute($value)
    {
        return $this->status == 'active';
    }

    public function getRoleNames()
    {
        return $this->roles ? $this->roles->pluck('name') : [];
    }

    public function getPermissionNames()
    {
        return $this->permissions ? $this->permissions->pluck('name') : [];
    }

    public function arena(): HasMany
    {
        return $this->hasMany(Arena::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(User::class, 'parent_id');
    }
}
