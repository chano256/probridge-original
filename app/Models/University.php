<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class University extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    /** @use HasFactory<\Database\Factories\UniversityFactory> */
    use HasFactory;

    protected $guarded = ['id'];
    protected $appends = ['name'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }

    public function bio(): HasOne
    {
        return $this->hasOne(UniversityBio::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class)->select(['name', 'code']);
    }

    public function getStatusAttribute()
    {
        return $this->deleted ? "Inactive" : "Active";
    }

    public function campus(): HasMany
    {
        return $this->hasMany(Campus::class);
    }

    public function faculty(): HasManyThrough
    {
        return $this->hasManyThrough(Faculty::class, Campus::class, 'university_id','campus_id');
    }

    public function applicationRequirement(): HasOne
    {
        return $this->hasOne(UniversityApplicationRequirement::class);
    }

    public function getNameAttribute()
    {
        return $this->user->name;
    }
}
