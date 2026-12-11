<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollPolicy extends Model
{
    protected $fillable = [
        'state',
        'effective_from',
        'effective_to',
        'pf_employee_rate',
        'pf_employer_rate',
        'pf_wage_ceiling',
        'esi_employee_rate',
        'esi_employer_rate',
        'esi_salary_ceiling',
        'lwf_employee_amount',
        'lwf_employer_amount',
        'lwf_months',
    ];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',
            'pf_employee_rate' => 'decimal:3',
            'pf_employer_rate' => 'decimal:3',
            'pf_wage_ceiling' => 'decimal:2',
            'esi_employee_rate' => 'decimal:3',
            'esi_employer_rate' => 'decimal:3',
            'esi_salary_ceiling' => 'decimal:2',
            'lwf_employee_amount' => 'decimal:2',
            'lwf_employer_amount' => 'decimal:2',
            'lwf_months' => 'array',
        ];
    }

    public function professionalTaxSlabs(): HasMany
    {
        return $this->hasMany(PayrollProfessionalTaxSlab::class);
    }
}
