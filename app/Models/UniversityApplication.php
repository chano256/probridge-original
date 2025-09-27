<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class UniversityApplication extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id','draft'];
    protected $appends = ['student_name', "programme", "university_name"];


    public function documents() {
        return $this->hasMany(ApplicationDocument::class, "application_id", "id");
    }

    public function student() {
        return $this->belongsTo(Student::class, "student_id", "id");
    }

    public function course() {
        return $this->belongsTo(Course::class, "course_id", "id");
    }

    public function approveRejectUser() {
        return $this->belongsTo(User::class, "approve_reject_by", "id");
    }

    public function admittedBy() {
        return $this->belongsTo(User::class, "admittted_by", "id");
    }
    
    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }

    public function university() 
    {
        return $this->belongsTo(University::class, "university_id", "id");
    }

    public function getStudentNameAttribute()
    {
        if (isset($this->student) && isset($this->student->user)) {
            return $this->student->user->name;
        }
        return null;
    }

    public function getUniversityNameAttribute()
    {
        if (isset($this->university) && isset($this->university->user)) {
            return $this->university->user->name;
        }
        return null;
    }

    public function getProgrammeAttribute()
    {
        return $this->course ? $this->course->name : null;  
    }
}
