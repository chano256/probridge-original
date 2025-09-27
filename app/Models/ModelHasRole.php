<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ModelHasRole extends Pivot
{
    protected $table = 'model_has_roles';

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
