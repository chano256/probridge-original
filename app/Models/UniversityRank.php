<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use OwenIt\Auditing\Contracts\Auditable;

class UniversityRank extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\UniversityRankFactory> */
    use HasFactory,\OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }

    public function unicode(): BelongsTo 
    {
        return $this->belongsTo(UniversityCode::class, 'code', 'id');
    }
}
