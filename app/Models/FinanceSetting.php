<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class FinanceSetting extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\FinanceSettingFactory> */
    use HasFactory;

    use \OwenIt\Auditing\Auditable;

    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStartOfFiscalYearAttribute()
    {
        return $this->start_of_fiscal_year_month.' '.$this->start_of_fiscal_year_day;
    }

    public function getEndOfFiscalYearAttribute()
    {
        return $this->end_of_fiscal_year_month.' '.$this->end_of_fiscal_year_day;
    }
}
