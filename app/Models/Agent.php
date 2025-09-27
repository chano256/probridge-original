<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Agent extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\AgentFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];
    
     /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'region' => 'array',
    ];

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
        return $this->hasOne(AgentBio::class);
    }

    public function getStatusAttribute()
    {
        return $this->deleted ? "Inactive" : "Active";
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'agent_id');
    }

    public function schools()
    {
        return $this->hasMany(HighSchool::class, 'agent_id');
    }

    public function noOfStudents()
    {
        return Student::where('agent_id', $this->agent_id)->count();
    }

    public function noOfSchools()
    {
        return HighSchool::where('agent_id', $this->agent_id)->count();
    }
  
    public function application() : HasManyThrough
    {
        return $this->hasManyThrough(UniversityApplication::class, Student::class);
    }
}
