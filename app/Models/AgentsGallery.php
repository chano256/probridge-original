<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class AgentsGallery extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\AgentsGalleryFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
