<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class ApplicationDocument extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public $timestamps = false;

    public function application()
    {
        return $this->belongsTo(UniversityApplication::class);
    }
}
