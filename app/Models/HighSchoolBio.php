<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class HighSchoolBio extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\HighSchoolBioFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function school(): BelongsTo
    {
        return $this->belongsTo(HighSchool::class, "school_id");
    }
}
