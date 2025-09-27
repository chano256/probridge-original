<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class PrimarySevenResults extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\PrimarySevenResultsFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];
    protected $casts = ['subjects' => 'json'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
