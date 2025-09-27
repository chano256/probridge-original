<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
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
        return $this->hasOne(StudentBio::class);
    }

    public function getStatusAttribute()
    {
        return $this->deleted ? "Inactive" : "Active";
    }

    public function seniorFourResult(): HasMany
    {
        return $this->HasMany(SeniorFourResults::class);
    }

    public function seniorSixResult(): HasMany
    {
        return $this->hasMany(SeniorSixResults::class);
    }

    public function primarySevenResult(): HasMany
    {
        return $this->HasMany(PrimarySevenResults::class);
    }

    public function attachment(): HasOne
    {
        return $this->hasOne(StudentAttachment::class);
    }

    public function careerChoice(): HasMany
    {
        return $this->hasMany(StudentCareerChoice::class);
    }

    public function drop(): HasMany
    {
        return $this->hasMany(StudentDrop::class);
    }

    public function application() : HasMany
    {
        return $this->hasMany(UniversityApplication::class);
    }
}
