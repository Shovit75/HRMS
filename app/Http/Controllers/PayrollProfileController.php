<?php

namespace App\Http\Controllers;

use App\DataTables\EmployeePayrollProfilesDataTable;
use App\Models\EmployeePayrollProfile;
use App\Models\User;
use App\Support\IndiaStates;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PayrollProfileController extends Controller
{
    private const SALARY_FIELDS = [
        'basic_salary',
        'dearness_allowance',
        'house_rent_allowance',
        'special_allowance',
        'other_earnings',
        'other_deductions',
    ];

    public function index(EmployeePayrollProfilesDataTable $dataTable)
    {
        $this->ensurePayrollManager();

        return $dataTable->render('backend.payroll.profiles.index');
    }

    public function create()
    {
        $this->ensurePayrollManager();

        $employees = User::query()
            ->where(fn ($query) => $query->whereNull('status')->orWhere('status', 'Active'))
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
            ->whereDoesntHave('payrollProfile')
            ->orderBy('name')
            ->get();

        return view('backend.payroll.profiles.create', [
            'employees' => $employees,
            'states' => IndiaStates::NAMES,
        ]);
    }

    public function store(Request $request)
    {
        $this->ensurePayrollManager();

        $validated = $this->validatedProfile($request, true);
        $isEligibleEmployee = User::query()
            ->whereKey($validated['user_id'])
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
            ->exists();

        if (! $isEligibleEmployee) {
            throw ValidationException::withMessages([
                'user_id' => 'Payroll profiles can only be assigned to employees and HR users.',
            ]);
        }

        $validated['pf_applicable'] = $request->boolean('pf_applicable');
        $validated['esi_applicable'] = $request->boolean('esi_applicable');

        EmployeePayrollProfile::create($validated);

        return redirect()->route('payroll.profiles.index')->with('success', 'Employee payroll profile created.');
    }

    public function edit(EmployeePayrollProfile $profile)
    {
        $this->ensurePayrollManager();
        $profile->load('user');

        return view('backend.payroll.profiles.edit', [
            'profile' => $profile,
            'states' => IndiaStates::NAMES,
        ]);
    }

    public function update(Request $request, EmployeePayrollProfile $profile)
    {
        $this->ensurePayrollManager();

        $validated = $this->validatedProfile($request);
        foreach (['pan', 'uan', 'esi_number'] as $sensitiveField) {
            if (! $request->filled($sensitiveField)) {
                unset($validated[$sensitiveField]);
            }
        }
        $validated['pf_applicable'] = $request->boolean('pf_applicable');
        $validated['esi_applicable'] = $request->boolean('esi_applicable');
        $profile->update($validated);

        return redirect()->route('payroll.profiles.index')->with('success', 'Employee payroll profile updated.');
    }

    private function validatedProfile(Request $request, bool $creating = false): array
    {
        if ($request->filled('pan')) {
            $request->merge(['pan' => Str::upper($request->input('pan'))]);
        }

        $rules = [
            'work_state' => ['required', Rule::in(IndiaStates::NAMES)],
            'pan' => ['nullable', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
            'uan' => ['nullable', 'digits:12'],
            'esi_number' => ['nullable', 'string', 'max:30'],
            'pf_applicable' => ['nullable', 'boolean'],
            'esi_applicable' => ['nullable', 'boolean'],
            'effective_from' => ['required', 'date'],
        ];

        foreach (self::SALARY_FIELDS as $field) {
            $rules[$field] = ['required', 'numeric', 'min:0', 'max:9999999999.99'];
        }

        if ($creating) {
            $rules['user_id'] = [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where(fn ($userQuery) => $userQuery->whereNull('status')->orWhere('status', 'Active'))),
                Rule::unique('employee_payroll_profiles', 'user_id'),
            ];
        }

        return $request->validate($rules);
    }

    private function ensurePayrollManager(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['Admin', 'HR']), 403);
    }
}
