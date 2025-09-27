<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class SchoolsGallery extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\SchoolsGalleryFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function school()
    {
        return $this->belongsTo(HighSchool::class);
    }
}
