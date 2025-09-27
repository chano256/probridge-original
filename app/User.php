<?php

namespace App;

use App\Models\Arena;
use App\Models\Country;
use App\Models\FinanceSetting;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\HasApiTokens;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Redactors\RightRedactor;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements Auditable
{
    use Notifiable;
    use HasRoles;
    use HasApiTokens;
    use \OwenIt\Auditing\Auditable;
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'primary_contact',
        'secondary_contact',
        'address',
        'photo',
        'user_types',
        'parent_id',
        'current_address',
        'home_address',
        'gender',
        'date_of_birth',
        'country_id',
        'wallpaper'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'current_address' => 'array',
        'home_address' => 'array',
    ];

    /**
    * Don't show password in audit logs
    *
    * @var array
    */
    protected $attributeModifiers = [
        'password' => RightRedactor::class,
        'username' => RightRedactor::class
    ];

    public static function getpermissionGroups()
    {
        $permission_groups = DB::table('permissions')
            ->select('group_name as name')
            ->groupBy('group_name')
            ->get();
        return $permission_groups;
    }

    public static function getpermissionsByGroupName($group_name)
    {
        $permissions = DB::table('permissions')
            ->select('name', 'id')
            ->where('group_name', $group_name)
            ->get();
        return $permissions;
    }

    public static function roleHasPermissions($role, $permissions)
    {
        $hasPermission = true;
        foreach ($permissions as $permission) {
            if (!$role->hasPermissionTo($permission->name)) {
                $hasPermission = false;
                return $hasPermission;
            }
        }
        return $hasPermission;
    }

    /**
     * Find the user instance for the given username(phone or email)
    */
    public function findForPassport(string $username): User
    {
        $user = $this->where('email', $username)->orWhere('primary_contact', $username)->first();

        abort_unless($user, 401, 'Login failed! Invalid username or password');

        return $user;
    }

    public function getStatusAttribute($value)
    {
        if (isset($value)) {
            $value = $this->active ? "active" : "inactive";
        }
        return $value;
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

    public function financeSetting(): HasOne
    {
        return $this->hasOne(FinanceSetting::class);
    }

    public function payment(): HasMany
    {
        return $this->hasMany(Payment::class, 'receiver_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
