<?php

namespace App\Services;

use App\Models\EmployeePayrollProfile;
use App\Models\PayrollPolicy;
use App\Models\PayrollProfessionalTaxSlab;
use Illuminate\Validation\ValidationException;

class PayrollCalculator
{
    public function snapshot(EmployeePayrollProfile $profile): array
    {
        return [
            'earnings' => $profile->monthlyEarnings(),
            'other_deductions' => (float) $profile->other_deductions,
            'pf_applicable' => $profile->pf_applicable,
            'esi_applicable' => $profile->esi_applicable,
        ];
    }

    public function calculate(
        array $salaryComponents,
        array $policy,
        int $month,
        int $daysInMonth,
        float $lopDays = 0,
        float $tdsAmount = 0,
    ): array {
        if ($lopDays < 0 || $lopDays > $daysInMonth || $tdsAmount < 0) {
            throw ValidationException::withMessages([
                'payroll' => 'LOP days and TDS must be valid non-negative amounts for this payroll period.',
            ]);
        }

        $payableDays = $daysInMonth - $lopDays;
        $payFactor = $payableDays / $daysInMonth;
        $earningLines = [];

        foreach ($salaryComponents['earnings'] as $name => $amount) {
            $earningLines[$name] = $this->money((float) $amount * $payFactor);
        }

        $grossSalary = $this->money(array_sum($earningLines));
        $basicAndDa = $this->money(
            (($salaryComponents['earnings']['Basic salary'] ?? 0)
                + ($salaryComponents['earnings']['Dearness allowance'] ?? 0)) * $payFactor,
        );
        $pfWageCeiling = $policy['pf_wage_ceiling'] ?? null;
        $pfWage = $pfWageCeiling === null
            ? $basicAndDa
            : min($basicAndDa, (float) $pfWageCeiling);

        $employeePf = ! empty($salaryComponents['pf_applicable'])
            ? $this->money($pfWage * (float) ($policy['pf_employee_rate'] ?? 0) / 100)
            : 0;
        $employerPf = ! empty($salaryComponents['pf_applicable'])
            ? $this->money($pfWage * (float) ($policy['pf_employer_rate'] ?? 0) / 100)
            : 0;

        $esiCeiling = $policy['esi_salary_ceiling'] ?? null;
        $esiEligible = ! empty($salaryComponents['esi_applicable'])
            && ($esiCeiling === null || array_sum($salaryComponents['earnings']) <= (float) $esiCeiling);
        $employeeEsi = $esiEligible
            ? $this->money($grossSalary * (float) ($policy['esi_employee_rate'] ?? 0) / 100)
            : 0;
        $employerEsi = $esiEligible
            ? $this->money($grossSalary * (float) ($policy['esi_employer_rate'] ?? 0) / 100)
            : 0;

        $professionalTaxSlab = collect($policy['professional_tax_slabs'] ?? [])
            ->first(fn ($slab) => $grossSalary >= (float) $slab['minimum_monthly_gross']
                && ($slab['maximum_monthly_gross'] === null || $grossSalary <= (float) $slab['maximum_monthly_gross']));
        $professionalTax = $grossSalary > 0 && $professionalTaxSlab
            ? $this->money((float) $professionalTaxSlab['monthly_amount'])
            : 0;
        $lwfMonths = array_map('intval', $policy['lwf_months'] ?? []);
        $lwfApplies = $grossSalary > 0 && in_array($month, $lwfMonths, true);
        $employeeLwf = $lwfApplies ? $this->money((float) ($policy['lwf_employee_amount'] ?? 0)) : 0;
        $employerLwf = $lwfApplies ? $this->money((float) ($policy['lwf_employer_amount'] ?? 0)) : 0;
        $otherDeductions = $this->money((float) ($salaryComponents['other_deductions'] ?? 0) * $payFactor);

        $deductionLines = [
            'Employee PF' => $employeePf,
            'Employee ESI' => $employeeEsi,
            'Professional Tax' => $professionalTax,
            'Employee LWF' => $employeeLwf,
            'TDS' => $this->money($tdsAmount),
            'Other deductions' => $otherDeductions,
        ];
        $totalDeductions = $this->money(array_sum($deductionLines));

        if ($totalDeductions > $grossSalary) {
            throw ValidationException::withMessages([
                'tds_amount' => 'Total deductions cannot exceed the employee’s payable gross salary.',
            ]);
        }

        $employerContributionLines = [
            'Employer PF' => $employerPf,
            'Employer ESI' => $employerEsi,
            'Employer LWF' => $employerLwf,
        ];

        return [
            'earning_lines' => $earningLines,
            'deduction_lines' => $deductionLines,
            'employer_contribution_lines' => $employerContributionLines,
            'gross_salary' => $grossSalary,
            'total_deductions' => $totalDeductions,
            'net_salary' => $this->money($grossSalary - $totalDeductions),
            'employer_cost' => $this->money($grossSalary + array_sum($employerContributionLines)),
        ];
    }

    public function policySnapshot(PayrollPolicy $policy): array
    {
        return [
            'state' => $policy->state,
            'pf_employee_rate' => (float) $policy->pf_employee_rate,
            'pf_employer_rate' => (float) $policy->pf_employer_rate,
            'pf_wage_ceiling' => $policy->pf_wage_ceiling === null ? null : (float) $policy->pf_wage_ceiling,
            'esi_employee_rate' => (float) $policy->esi_employee_rate,
            'esi_employer_rate' => (float) $policy->esi_employer_rate,
            'esi_salary_ceiling' => $policy->esi_salary_ceiling === null ? null : (float) $policy->esi_salary_ceiling,
            'professional_tax_slabs' => $policy->professionalTaxSlabs
                ->map(fn (PayrollProfessionalTaxSlab $slab) => [
                    'minimum_monthly_gross' => (float) $slab->minimum_monthly_gross,
                    'maximum_monthly_gross' => $slab->maximum_monthly_gross === null ? null : (float) $slab->maximum_monthly_gross,
                    'monthly_amount' => (float) $slab->monthly_amount,
                ])
                ->all(),
            'lwf_employee_amount' => (float) $policy->lwf_employee_amount,
            'lwf_employer_amount' => (float) $policy->lwf_employer_amount,
            'lwf_months' => $policy->lwf_months ?? [],
        ];
    }

    private function money(float $amount): float
    {
        return round($amount, 2, PHP_ROUND_HALF_UP);
    }
}
