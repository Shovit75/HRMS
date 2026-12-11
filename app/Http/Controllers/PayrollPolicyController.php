<?php

namespace App\Http\Controllers;

use App\DataTables\PayrollPoliciesDataTable;
use App\Models\PayrollPolicy;
use App\Support\IndiaStates;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayrollPolicyController extends Controller
{
    public function index(PayrollPoliciesDataTable $dataTable)
    {
        $this->ensurePayrollManager();

        return $dataTable->render('backend.payroll.policies.index');
    }

    public function create()
    {
        $this->ensurePayrollManager();

        return view('backend.payroll.policies.create', ['states' => IndiaStates::NAMES]);
    }

    public function store(Request $request)
    {
        $this->ensurePayrollManager();

        $data = $this->validatedPolicy($request);
        $this->assertNoOverlap($data);

        DB::transaction(function () use ($data) {
            $slabs = $data['professional_tax_slabs'] ?? [];
            unset($data['professional_tax_slabs']);
            $policy = PayrollPolicy::create($data);
            $policy->professionalTaxSlabs()->createMany($slabs);
        });

        return redirect()->route('payroll.policies.index')->with('success', 'Payroll policy created.');
    }

    public function edit(PayrollPolicy $policy)
    {
        $this->ensurePayrollManager();
        $policy->load('professionalTaxSlabs');

        return view('backend.payroll.policies.edit', ['policy' => $policy, 'states' => IndiaStates::NAMES]);
    }

    public function update(Request $request, PayrollPolicy $policy)
    {
        $this->ensurePayrollManager();

        $data = $this->validatedPolicy($request);
        $this->assertNoOverlap($data, $policy);

        DB::transaction(function () use ($data, $policy) {
            $slabs = $data['professional_tax_slabs'] ?? [];
            unset($data['professional_tax_slabs']);
            $policy->update($data);
            $policy->professionalTaxSlabs()->delete();
            $policy->professionalTaxSlabs()->createMany($slabs);
        });

        return redirect()->route('payroll.policies.index')->with('success', 'Payroll policy updated.');
    }

    private function validatedPolicy(Request $request): array
    {
        $data = $request->validate([
            'state' => ['required', 'string', 'max:100', 'in:'.implode(',', IndiaStates::NAMES)],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'pf_employee_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'pf_employer_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'pf_wage_ceiling' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'esi_employee_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'esi_employer_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'esi_salary_ceiling' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'lwf_employee_amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'lwf_employer_amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'lwf_months' => ['nullable', 'array'],
            'lwf_months.*' => ['integer', 'between:1,12'],
            'professional_tax_slabs' => ['nullable', 'array'],
            'professional_tax_slabs.*.minimum_monthly_gross' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'professional_tax_slabs.*.maximum_monthly_gross' => ['nullable', 'numeric', 'gt:professional_tax_slabs.*.minimum_monthly_gross', 'max:9999999999.99'],
            'professional_tax_slabs.*.monthly_amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        $slabs = array_map(fn (array $slab) => [
            'minimum_monthly_gross' => $slab['minimum_monthly_gross'],
            'maximum_monthly_gross' => $slab['maximum_monthly_gross'] ?? null,
            'monthly_amount' => $slab['monthly_amount'],
        ], $data['professional_tax_slabs'] ?? []);

        usort($slabs, fn (array $a, array $b) => (float) $a['minimum_monthly_gross'] <=> (float) $b['minimum_monthly_gross']);

        foreach ($slabs as $index => $slab) {
            $next = $slabs[$index + 1] ?? null;

            if ($next && ($slab['maximum_monthly_gross'] === null
                || (float) $next['minimum_monthly_gross'] <= (float) $slab['maximum_monthly_gross'])) {
                throw ValidationException::withMessages([
                    'professional_tax_slabs' => 'Professional tax gross-salary slabs cannot overlap.',
                ]);
            }
        }

        return [
            ...$data,
            'effective_to' => $data['effective_to'] ?? null,
            'lwf_months' => array_values(array_unique(array_map('intval', $data['lwf_months'] ?? []))),
            'professional_tax_slabs' => $slabs,
        ];
    }

    private function assertNoOverlap(array $data, ?PayrollPolicy $ignore = null): void
    {
        $start = $data['effective_from'];
        $end = $data['effective_to'];

        $overlapExists = PayrollPolicy::query()
            ->where('state', $data['state'])
            ->when($ignore, fn ($query) => $query->where('id', '!=', $ignore->id))
            ->where(fn ($query) => $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', $start))
            ->where(fn ($query) => $end === null
                ? $query->whereNotNull('effective_from')
                : $query->whereDate('effective_from', '<=', $end))
            ->exists();

        if ($overlapExists) {
            throw ValidationException::withMessages([
                'effective_from' => 'This date range overlaps another policy for the selected state.',
            ]);
        }
    }

    private function ensurePayrollManager(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['Admin', 'HR']), 403);
    }
}
