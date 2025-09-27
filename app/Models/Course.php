<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Course extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'relevant_subjects' => 'array',
        'desired_subjects' => 'array' ,
        'essential_subjects' => 'array'
    ];

    public function department() : BelongsTo
    {
        return $this->belongsTo(FacultyDepartment::class, 'department_id');
    }

    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }
}
