<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipEligibilityCreteria extends Model
{
    /** @use HasFactory<\Database\Factories\ScholarshipEligibilityCreteriaFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }
}
