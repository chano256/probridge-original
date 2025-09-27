<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModeOfStudy extends Model
{
    /** @use HasFactory<\Database\Factories\ModeOfStudyFactory> */
    use HasFactory;

    protected $guarded = ['id'];
}
