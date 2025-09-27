<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolSpeciality extends Model
{
    /** @use HasFactory<\Database\Factories\SchoolSpecialityFactory> */
    use HasFactory;

    protected $guarded = ['id'];
}
