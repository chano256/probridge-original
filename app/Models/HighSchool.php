<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HighSchool extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\HighSchoolFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bio(): HasOne
    {
        return $this->hasOne(HighSchoolBio::class, "school_id");
    }

    public function getStatusAttribute()
    {
        return $this->deleted ? "Inactive" : "Active";
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'school_id');
    }

    public function application() : HasManyThrough
    {
        return $this->hasManyThrough(UniversityApplication::class, Student::class);
    }
}
