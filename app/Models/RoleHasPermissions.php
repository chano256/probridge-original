<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Role;

class RoleHasPermissions extends Model
{
    protected $table = 'role_has_permissions';

    public function roles()
    {
        return $this->belongsTo(Role::class); // this matches the Eloquent model
    }
}
