<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use OwenIt\Auditing\Contracts\Auditable;

class Faculty extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\FacultyFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function accreditedSchool(): BelongsTo
    {
        return $this->belongsTo(AccreditedSchool::class);
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }

    public function department(): HasMany
    {
        return $this->hasMany(FacultyDepartment::class);
    }

    public function course(): HasManyThrough
    {
        return $this->hasManyThrough(Course::class, FacultyDepartment::class, 'faculty_id', 'department_id');
    }

    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }
}
