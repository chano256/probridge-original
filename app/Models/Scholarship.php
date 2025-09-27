<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scholarship extends Model
{
    /** @use HasFactory<\Database\Factories\ScholarshipFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    public function scholarship_type()
    {
        return $this->belongsTo(ScholarshipType::class);
    }

    public function sponsoring_organization()
    {
        return $this->belongsTo(ScholarshipOrganization::class, 'sponsoring_organization_id', 'id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function application(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class);
    }
}
