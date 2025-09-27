<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccreditationStatus extends Model
{
    /** @use HasFactory<\Database\Factories\AccreditationStatusFactory> */
    use HasFactory;

    protected $guarded = ['id'];
}
