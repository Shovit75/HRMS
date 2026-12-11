<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeePayrollProfile extends Model
{
    protected $fillable = [
        'user_id',
        'work_state',
        'pan',
        'uan',
        'esi_number',
        'pf_applicable',
        'esi_applicable',
        'basic_salary',
        'dearness_allowance',
        'house_rent_allowance',
        'special_allowance',
        'other_earnings',
        'other_deductions',
        'effective_from',
    ];

    protected function casts(): array
    {
        return [
            'pan' => 'encrypted',
            'uan' => 'encrypted',
            'esi_number' => 'encrypted',
            'pf_applicable' => 'boolean',
            'esi_applicable' => 'boolean',
            'basic_salary' => 'decimal:2',
            'dearness_allowance' => 'decimal:2',
            'house_rent_allowance' => 'decimal:2',
            'special_allowance' => 'decimal:2',
            'other_earnings' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'effective_from' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function monthlyEarnings(): array
    {
        return [
            'Basic salary' => (float) $this->basic_salary,
            'Dearness allowance' => (float) $this->dearness_allowance,
            'House rent allowance' => (float) $this->house_rent_allowance,
            'Special allowance' => (float) $this->special_allowance,
            'Other earnings' => (float) $this->other_earnings,
        ];
    }

    public function monthlyGross(): float
    {
        return array_sum($this->monthlyEarnings());
    }
}
