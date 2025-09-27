<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\RefreshesPermissionCache;

class Permission extends \Spatie\Permission\Models\Permission
{
    use HasPermissions;
    use RefreshesPermissionCache;
    use HasFactory;

    protected $guarded = ['id'];

    public function ScopeAssigned()
    {
        return User::withPermission($this->name)->exists() || Role::withPermission($this->name)->exists();
    }
}
