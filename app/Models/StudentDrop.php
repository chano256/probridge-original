<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentDrop extends Model
{
    /** @use HasFactory<\Database\Factories\StudentDropFactory> */
    use HasFactory;

    protected $casts = ['reasons' => 'array'];

    protected $guarded = ['id'];

}
