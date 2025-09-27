<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class BillingSubCategory extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\BillingSubCategoryFactory> */
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    protected $casts = [
        'features' => 'array',
    ];

    public function billingCategory(): BelongsTo
    {
        return $this->belongsTo(BillingCategory::class);
    }

    public function billingPackage(): BelongsTo
    {
        return $this->BelongsTo(BillingPackage::class);
    }
}
