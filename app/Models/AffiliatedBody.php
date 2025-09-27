<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliatedBody extends Model
{
    /** @use HasFactory<\Database\Factories\AffiliatedBodyFactory> */
    use HasFactory;

    protected $guarded = ['id'];
}
