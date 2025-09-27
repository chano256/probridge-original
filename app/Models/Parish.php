<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parish extends Model
{
    use HasFactory;

    protected $table = 'parishes';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'sub_county_id',
    ];

    public function subCounty()
    {
        return $this->belongsTo(SubCounty::class);
    }

    public function villages()
    {
        return $this->hasMany(Village::class);
    }
}
