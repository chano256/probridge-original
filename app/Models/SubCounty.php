<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCounty extends Model
{
    use HasFactory;

    protected $table = 'sub_counties';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'county_id',
    ];

    public function county()
    {
        return $this->belongsTo(County::class);
    }

    public function parishes()
    {
        return $this->hasMany(Parish::class);
    }
}
