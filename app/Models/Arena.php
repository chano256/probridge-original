<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Arena extends Model
{
    /** @use HasFactory<\Database\Factories\ArenaFactory> */
    use HasFactory;

    protected $casts = [
        'universities' => 'array',
        'high_schools' => 'array',
        'agents' => 'array',
        'scholarships' => 'array',
        'students' => 'array',
    ];

    protected $guarded = ['id','deleted', 'completed', 'draft'];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function universities()
    {
        $univs = $this->universities ?? [];
        return University::find($univs);
    }

    public function highSchools()
    {
        $h_Schs = $this->high_schools ?? [];
        return HighSchool::find($h_Schs);
    }

    public function students()
    {
        $studts = $this->students ?? [];
        return Student::find($studts);
    }

    public function agents()
    {
        $agts = $this->agents ?? [];
        return Agent::find($agts);
    }

    public function scholarships()
    {
        $schs = $this->scholarships ?? [];
        return Scholarship::find($schs);
    }

    public function scopeActive() 
    {
        return $this->query()
        ->whereUserId(auth()->user()->id)
        ->where('completed', false)
        ->where('draft', false)
        ->where('deleted', false);
    }

}
