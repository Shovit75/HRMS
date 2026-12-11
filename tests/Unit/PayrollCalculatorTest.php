<?php

use App\Services\PayrollCalculator;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class);

test('payroll calculator prorates monthly salary and applies configured deductions', function () {
    $result = app(PayrollCalculator::class)->calculate(
        [
            'earnings' => [
                'Basic salary' => 20000,
                'Dearness allowance' => 5000,
                'House rent allowance' => 10000,
            ],
            'other_deductions' => 1000,
            'pf_applicable' => true,
            'esi_applicable' => false,
        ],
        [
            'pf_employee_rate' => 12,
            'pf_employer_rate' => 12,
            'pf_wage_ceiling' => null,
            'esi_employee_rate' => 0,
            'esi_employer_rate' => 0,
            'esi_salary_ceiling' => null,
            'professional_tax_slabs' => [[
                'minimum_monthly_gross' => 0,
                'maximum_monthly_gross' => null,
                'monthly_amount' => 200,
            ]],
            'lwf_employee_amount' => 20,
            'lwf_employer_amount' => 40,
            'lwf_months' => [3],
        ],
        3,
        30,
        2,
        100,
    );

    expect($result['gross_salary'])->toBe(32666.67)
        ->and($result['deduction_lines']['Employee PF'])->toBe(2800.0)
        ->and($result['deduction_lines']['Professional Tax'])->toBe(200.0)
        ->and($result['deduction_lines']['Employee LWF'])->toBe(20.0)
        ->and($result['deduction_lines']['TDS'])->toBe(100.0)
        ->and($result['total_deductions'])->toBe(4053.33)
        ->and($result['net_salary'])->toBe(28613.34)
        ->and($result['employer_cost'])->toBe(35506.67);
});

test('payroll calculator rejects invalid lop and deductions exceeding gross pay', function () {
    $calculator = app(PayrollCalculator::class);
    $salary = [
        'earnings' => ['Basic salary' => 1000],
        'other_deductions' => 0,
        'pf_applicable' => false,
        'esi_applicable' => false,
    ];

    expect(fn () => $calculator->calculate($salary, [], 1, 30, 31))
        ->toThrow(ValidationException::class);

    expect(fn () => $calculator->calculate($salary, [], 1, 30, 0, 1001))
        ->toThrow(ValidationException::class);
});

test('esi eligibility uses contracted gross before lop proration', function () {
    $result = app(PayrollCalculator::class)->calculate(
        [
            'earnings' => ['Basic salary' => 20000],
            'other_deductions' => 0,
            'pf_applicable' => false,
            'esi_applicable' => true,
        ],
        [
            'esi_employee_rate' => 1,
            'esi_employer_rate' => 2,
            'esi_salary_ceiling' => 15000,
        ],
        1,
        30,
        10,
    );

    expect($result['gross_salary'])->toBe(13333.33)
        ->and($result['deduction_lines']['Employee ESI'])->toBe(0)
        ->and($result['employer_contribution_lines']['Employer ESI'])->toBe(0);
});
