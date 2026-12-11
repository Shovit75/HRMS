<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollProfessionalTaxSlab extends Model
{
    protected $fillable = [
        'payroll_policy_id',
        'minimum_monthly_gross',
        'maximum_monthly_gross',
        'monthly_amount',
    ];

    protected function casts(): array
    {
        return [
            'minimum_monthly_gross' => 'decimal:2',
            'maximum_monthly_gross' => 'decimal:2',
            'monthly_amount' => 'decimal:2',
        ];
    }

    public function policy(): BelongsTo
    {
        return $this->belongsTo(PayrollPolicy::class, 'payroll_policy_id');
    }
}
