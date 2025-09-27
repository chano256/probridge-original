<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UniversityBio extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\UniversityBioFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }
}
