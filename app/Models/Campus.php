<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use OwenIt\Auditing\Contracts\Auditable;

class Campus extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\CampusFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function faculty(): HasMany
    {
        return $this->hasMany(Faculty::class);
    }
}
