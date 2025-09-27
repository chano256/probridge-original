<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class UniversitiesGallery extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\UniversitiesGalleryFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function university()
    {
        return $this->belongsTo(University::class);
    }
}
