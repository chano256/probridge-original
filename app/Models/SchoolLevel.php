<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolLevel extends Model
{
    /** @use HasFactory<\Database\Factories\SchoolLevelFactory> */
    use HasFactory;

    protected $guarded = ['id'];
}
