<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollItem extends Model
{
    protected $fillable = [
        'payroll_run_id',
        'user_id',
        'profile_id',
        'salary_components',
        'policy_snapshot',
        'earning_lines',
        'deduction_lines',
        'employer_contribution_lines',
        'days_in_month',
        'lop_days',
        'gross_salary',
        'total_deductions',
        'net_salary',
        'employer_cost',
    ];

    protected function casts(): array
    {
        return [
            'salary_components' => 'array',
            'policy_snapshot' => 'array',
            'earning_lines' => 'array',
            'deduction_lines' => 'array',
            'employer_contribution_lines' => 'array',
            'days_in_month' => 'integer',
            'lop_days' => 'decimal:2',
            'gross_salary' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'employer_cost' => 'decimal:2',
        ];
    }

    public function run(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class, 'payroll_run_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(EmployeePayrollProfile::class, 'profile_id');
    }
}
