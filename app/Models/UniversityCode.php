<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class UniversityCode extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\UniversityCodeFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function ScopeActive()
    {
        return $this->query()->where('deleted', false);
    }
}
