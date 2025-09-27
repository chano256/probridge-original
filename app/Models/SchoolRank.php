<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolRank extends Model
{
    /** @use HasFactory<\Database\Factories\SchoolRankFactory> */
    use HasFactory;

    protected $guarded = ['id'];
}
