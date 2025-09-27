<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\BelongsToRelationship;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Support\Str;

class BillingPackage extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\BillingPackageFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function billingSubCategory(): BelongsTo
    {
        return $this->belongsTo(BillingSubCategory::class);
    }

    // public function stakeholder() : Attribute 
    // {
    //     return Attribute::make(
    //         //get: fn (string $value) => Str::plural($value),
    //         set: fn (string $value) => Str::plural($value),
    //     );
    // }
}
