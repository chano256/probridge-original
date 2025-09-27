<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;

class FacultyDepartment extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\FacultyDepartmentFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function faculty() : BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function course(): HasMany
    {
        return $this->hasMany(Course::class, 'department_id');
    }

    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }
}
