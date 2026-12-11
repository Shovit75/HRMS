<?php

use App\Models\EmployeePayrollProfile;
use App\Models\PayrollPolicy;
use App\Models\PayrollProfessionalTaxSlab;
use App\Models\PayrollRun;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

function createPayrollHr(): User
{
    $role = Role::create(['name' => 'HR', 'guard_name' => 'web']);
    $hr = User::factory()->create();
    $hr->assignRole($role);

    return $hr;
}

test('HR can create and finalize a monthly payroll run and employees only access their own finalized payslips', function () {
    $hr = createPayrollHr();
    $employee = User::factory()->create(['name' => 'Payroll Employee']);
    $otherEmployee = User::factory()->create(['name' => 'Other Employee']);
    $profile = EmployeePayrollProfile::create([
        'user_id' => $employee->id,
        'work_state' => 'Karnataka',
        'pf_applicable' => true,
        'esi_applicable' => false,
        'basic_salary' => 30000,
        'dearness_allowance' => 0,
        'house_rent_allowance' => 0,
        'special_allowance' => 0,
        'other_earnings' => 0,
        'other_deductions' => 0,
        'effective_from' => '2025-04-01',
    ]);
    $policy = PayrollPolicy::create([
        'state' => 'Karnataka',
        'effective_from' => '2025-01-01',
        'effective_to' => null,
        'pf_employee_rate' => 10,
        'pf_employer_rate' => 10,
        'pf_wage_ceiling' => null,
        'esi_employee_rate' => 0,
        'esi_employer_rate' => 0,
        'esi_salary_ceiling' => null,
        'lwf_employee_amount' => 0,
        'lwf_employer_amount' => 0,
        'lwf_months' => [],
    ]);
    PayrollProfessionalTaxSlab::create([
        'payroll_policy_id' => $policy->id,
        'minimum_monthly_gross' => 0,
        'maximum_monthly_gross' => null,
        'monthly_amount' => 100,
    ]);

    $this->actingAs($hr)
        ->post(route('payroll.runs.store'), ['year' => 2025, 'month' => 4])
        ->assertRedirect();

    $run = PayrollRun::with('items')->firstOrFail();
    $item = $run->items->firstOrFail();
    expect($run->status)->toBe('Draft')
        ->and($item->profile_id)->toBe($profile->id)
        ->and((float) $item->gross_salary)->toBe(30000.0)
        ->and((float) $item->net_salary)->toBe(26900.0);

    $this->get(route('payroll.runs.show', $run))
        ->assertOk()
        ->assertSee('Payroll · April 2025')
        ->assertSee('payroll-items-table');

    $this->get(route('payroll.runs.show', $run).'?draw=1&start=0&length=10', [
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'application/json',
    ])->assertOk()
        ->assertJsonPath('data.0.employee', 'Payroll Employee')
        ->assertJsonPath('data.0.net_salary', '₹ 26,900.00');

    $this->get(route('payroll.profiles.index'))->assertOk()->assertSee('Employee payroll profiles');
    $this->get(route('payroll.policies.create'))->assertOk()->assertSee('Create state payroll policy');

    $this->put(route('payroll.items.update', $item), [
        'lop_days' => 1,
        'tds_amount' => 200,
    ])->assertRedirect(route('payroll.runs.show', $run));

    expect((float) $item->fresh()->net_salary)->toBe(25800.0);

    $this->post(route('payroll.runs.finalize', $run))
        ->assertRedirect(route('payroll.runs.show', $run));
    expect($run->fresh()->status)->toBe('Finalized');
    $this->get(route('payroll.runs.export', $run))
        ->assertOk()
        ->assertDownload('salary-register-2025-04.csv');

    $this->put(route('payroll.items.update', $item), [
        'lop_days' => 0,
        'tds_amount' => 0,
    ])->assertForbidden();

    $profile->update(['work_state' => 'Maharashtra']);

    $this->actingAs($employee)
        ->get(route('payroll.payslips.show', $item))
        ->assertOk()
        ->assertSee('Payroll Employee')
        ->assertSee('Karnataka')
        ->assertDontSee('Maharashtra')
        ->assertSee('Net pay');

    $this->get(route('payroll.payslips.index'))->assertOk()->assertSee('My payslips');

    $this->actingAs($otherEmployee)
        ->get(route('payroll.payslips.show', $item))
        ->assertForbidden();
});

test('payroll policy effective ranges cannot overlap within a state', function () {
    $hr = createPayrollHr();
    $payload = [
        'state' => 'Goa',
        'effective_from' => '2025-01-01',
        'effective_to' => '2025-12-31',
        'pf_employee_rate' => 0,
        'pf_employer_rate' => 0,
        'esi_employee_rate' => 0,
        'esi_employer_rate' => 0,
        'lwf_employee_amount' => 0,
        'lwf_employer_amount' => 0,
    ];

    $this->actingAs($hr)
        ->post(route('payroll.policies.store'), $payload)
        ->assertRedirect(route('payroll.policies.index'));

    $this->from(route('payroll.policies.create'))
        ->post(route('payroll.policies.store'), [
            ...$payload,
            'effective_from' => '2025-06-01',
            'effective_to' => null,
        ])
        ->assertRedirect(route('payroll.policies.create'))
        ->assertSessionHasErrors('effective_from');

    $slabPolicy = [
        ...$payload,
        'state' => 'Delhi',
        'effective_to' => null,
        'professional_tax_slabs' => [
            ['minimum_monthly_gross' => 0, 'maximum_monthly_gross' => 14999.99, 'monthly_amount' => 0],
            ['minimum_monthly_gross' => 15000, 'maximum_monthly_gross' => null, 'monthly_amount' => 200],
        ],
    ];
    $this->post(route('payroll.policies.store'), $slabPolicy)
        ->assertRedirect(route('payroll.policies.index'));
    expect(PayrollPolicy::where('state', 'Delhi')->firstOrFail()->professionalTaxSlabs()->count())->toBe(2);

    $this->from(route('payroll.policies.create'))
        ->post(route('payroll.policies.store'), [
            ...$slabPolicy,
            'state' => 'Rajasthan',
            'professional_tax_slabs' => [
                ['minimum_monthly_gross' => 0, 'maximum_monthly_gross' => 20000, 'monthly_amount' => 100],
                ['minimum_monthly_gross' => 15000, 'maximum_monthly_gross' => null, 'monthly_amount' => 200],
            ],
        ])
        ->assertRedirect(route('payroll.policies.create'))
        ->assertSessionHasErrors('professional_tax_slabs');

    $this->get(route('payroll.policies.index'))
        ->assertOk()
        ->assertSee('State payroll policies');
});

test('payroll profile form encrypts identifiers and blank updates retain saved identifiers', function () {
    $hr = createPayrollHr();
    $employee = User::factory()->create();

    $payload = [
        'user_id' => $employee->id,
        'work_state' => 'Maharashtra',
        'pan' => 'abcde1234f',
        'uan' => '123456789012',
        'esi_number' => 'ESI123',
        'pf_applicable' => '1',
        'effective_from' => '2025-01-01',
        'basic_salary' => 25000,
        'dearness_allowance' => 0,
        'house_rent_allowance' => 5000,
        'special_allowance' => 0,
        'other_earnings' => 0,
        'other_deductions' => 0,
    ];

    $this->actingAs($hr)
        ->post(route('payroll.profiles.store'), $payload)
        ->assertRedirect(route('payroll.profiles.index'));

    $profile = EmployeePayrollProfile::firstOrFail();
    expect($profile->pan)->toBe('ABCDE1234F')
        ->and(DB::table('employee_payroll_profiles')->where('id', $profile->id)->value('pan'))->not->toBe('ABCDE1234F');

    unset($payload['user_id'], $payload['pan'], $payload['uan'], $payload['esi_number']);
    $this->put(route('payroll.profiles.update', $profile), $payload)
        ->assertRedirect(route('payroll.profiles.index'));

    expect($profile->fresh()->pan)->toBe('ABCDE1234F')
        ->and($profile->fresh()->uan)->toBe('123456789012')
        ->and($profile->fresh()->esi_number)->toBe('ESI123');
});
