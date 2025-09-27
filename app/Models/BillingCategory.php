<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;

class BillingCategory extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\BillingCategoryFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function billingSubCategory(): HasMany
    {
        return $this->hasMany(BillingSubCategory::class);
    }
}
