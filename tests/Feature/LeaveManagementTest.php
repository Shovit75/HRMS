<?php

use App\DataTables\LeaveApplicationsDataTable;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\LeaveTypeController;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;

function registerLeaveFeatureRoutes(): void
{
    if (! Route::has('leave-types.index')) {
        Route::middleware(['web', 'auth'])->get('/test/leave-types', [LeaveTypeController::class, 'index'])->name('leave-types.index');
        Route::middleware(['web', 'auth'])->get('/test/leave-types/create', [LeaveTypeController::class, 'create'])->name('leave-types.create');
        Route::middleware(['web', 'auth'])->post('/test/leave-types', [LeaveTypeController::class, 'store'])->name('leave-types.store');
        Route::middleware(['web', 'auth'])->get('/test/leave-types/{leaveType}/edit', [LeaveTypeController::class, 'edit'])->name('leave-types.edit');
        Route::middleware(['web', 'auth'])->put('/test/leave-types/{leaveType}', [LeaveTypeController::class, 'update'])->name('leave-types.update');
        Route::middleware(['web', 'auth'])->delete('/test/leave-types/{leaveType}', [LeaveTypeController::class, 'destroy'])->name('leave-types.destroy');
    }

    if (! Route::has('leaves.index')) {
        Route::middleware(['web', 'auth'])->get('/test/leaves', [LeaveApplicationController::class, 'index'])->name('leaves.index');
        Route::middleware(['web', 'auth'])->get('/test/leaves/create', [LeaveApplicationController::class, 'create'])->name('leaves.create');
        Route::middleware(['web', 'auth'])->post('/test/leaves', [LeaveApplicationController::class, 'store'])->name('leaves.store');
        Route::middleware(['web', 'auth'])->post('/test/leaves/{leaveApplication}/review', [LeaveApplicationController::class, 'review'])->name('leaves.review');
    }

    Route::getRoutes()->refreshNameLookups();
}

function createLeaveAdmin(): User
{
    $role = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
    $admin = User::factory()->create();
    $admin->assignRole($role);

    return $admin;
}

function createLeaveHr(): User
{
    $role = Role::create(['name' => 'HR', 'guard_name' => 'web']);
    $hr = User::factory()->create();
    $hr->assignRole($role);

    return $hr;
}

beforeEach(function () {
    registerLeaveFeatureRoutes();
});

test('admins can manage leave types and non-admins cannot', function () {
    $admin = createLeaveAdmin();

    $this->actingAs($admin)
        ->get(route('leave-types.index'))
        ->assertOk()
        ->assertSee('leave-types-table');

    $this->post(route('leave-types.store'), [
        'name' => 'Annual Leave',
        'description' => 'Planned time off',
        'status' => 'Active',
        'annual_limit_days' => 20,
    ])->assertRedirect(route('leave-types.index'));

    $leaveType = LeaveType::where('name', 'Annual Leave')->firstOrFail();
    $this->put(route('leave-types.update', $leaveType), [
        'name' => 'Vacation',
        'description' => null,
        'status' => 'Inactive',
        'annual_limit_days' => 25,
    ])->assertRedirect(route('leave-types.index'));

    $this->get(route('leave-types.index', ['draw' => 1, 'start' => 0, 'length' => 10]), [
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'application/json',
    ])
        ->assertOk()
        ->assertJsonPath('recordsTotal', 1)
        ->assertJsonPath('data.0.annual_limit_days', 25)
        ->assertJsonFragment(['name' => 'Vacation']);

    $this->assertDatabaseHas('leave_types', [
        'id' => $leaveType->id,
        'name' => 'Vacation',
        'status' => 'Inactive',
        'annual_limit_days' => 25,
    ]);

    $employee = User::factory()->create();
    $this->actingAs($employee)->get(route('leave-types.index'))->assertForbidden();
    $this->post(route('leave-types.store'), [
        'name' => 'Unauthorized',
        'status' => 'Active',
    ])->assertForbidden();
});

test('employees create leave applications and see only their own history', function () {
    $leaveType = LeaveType::create(['name' => 'Annual Leave', 'status' => 'Active']);
    $inactiveType = LeaveType::create(['name' => 'Legacy Leave', 'status' => 'Inactive']);
    $employee = User::factory()->create();
    $otherEmployee = User::factory()->create();
    $otherApplication = LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $otherEmployee->id,
        'start_date' => '2027-01-01',
        'end_date' => '2027-01-02',
        'reason' => 'Other employee',
        'status' => 'Pending',
    ]);

    $this->actingAs($employee)
        ->get(route('leaves.create'))
        ->assertOk()
        ->assertSee('Annual Leave')
        ->assertSee('data-flatpickr="datetime"', false)
        ->assertDontSee('Legacy Leave');

    $this->post(route('leaves.store'), [
        'leave_type_id' => $leaveType->id,
        'start_date' => '2027-02-01 09:30',
        'end_date' => '2027-02-03 17:00',
        'reason' => 'Family event',
    ])->assertRedirect(route('leaves.index'));

    $this->assertDatabaseHas('leave_applications', [
        'user_id' => $employee->id,
        'leave_type_id' => $leaveType->id,
        'status' => 'Pending',
        'reason' => 'Family event',
        'start_date' => '2027-02-01 09:30:00',
        'end_date' => '2027-02-03 17:00:00',
    ]);

    $this->get(route('leaves.index'))
        ->assertOk()
        ->assertSee('leave-applications-table')
        ->assertSee('My Leave Applications');

    $this->get(route('leaves.index', ['draw' => 1, 'start' => 0, 'length' => 10]), [
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'application/json',
    ])
        ->assertOk()
        ->assertJsonPath('recordsTotal', 1)
        ->assertJsonFragment(['reason' => 'Family event'])
        ->assertJsonMissing(['reason' => 'Other employee']);

    expect($otherApplication->fresh())->not->toBeNull();
});

test('admins and HR can create leave applications for employee accounts', function () {
    $hr = createLeaveHr();
    $admin = createLeaveAdmin();
    $employeeRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
    $employee = User::factory()->create();
    $employee->assignRole($employeeRole);
    $leaveType = LeaveType::create(['name' => 'Annual Leave', 'status' => 'Active', 'annual_limit_days' => 4]);

    $this->actingAs($hr)
        ->get(route('leaves.create'))
        ->assertOk()
        ->assertSee($employee->name)
        ->assertSee($hr->name)
        ->assertDontSee($admin->name);

    $this->post(route('leaves.store'), [
        'user_id' => $employee->id,
        'leave_type_id' => $leaveType->id,
        'start_date' => '2027-03-01',
        'end_date' => '2027-03-02',
        'reason' => 'HR submitted leave',
    ])->assertRedirect(route('leaves.index'));

    $this->post(route('leaves.store'), [
        'user_id' => $hr->id,
        'leave_type_id' => $leaveType->id,
        'start_date' => '2027-05-01',
        'end_date' => '2027-05-04',
        'reason' => 'HR personal leave',
    ])->assertRedirect(route('leaves.index'));

    $this->post(route('leaves.store'), [
        'user_id' => $hr->id,
        'leave_type_id' => $leaveType->id,
        'start_date' => '2027-05-05',
        'end_date' => '2027-05-05',
        'reason' => 'HR additional day',
    ])->assertSessionHasErrors('start_date');

    $this->actingAs($admin)
        ->post(route('leaves.store'), [
            'user_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => '2027-04-01',
            'end_date' => '2027-04-02',
            'reason' => 'Admin submitted leave',
        ])
        ->assertRedirect(route('leaves.index'));

    $this->assertDatabaseHas('leave_applications', [
        'user_id' => $employee->id,
        'reason' => 'HR submitted leave',
        'status' => 'Pending',
    ]);
    $this->assertDatabaseHas('leave_applications', [
        'user_id' => $hr->id,
        'reason' => 'HR personal leave',
        'status' => 'Pending',
    ]);

    $hrApplication = LeaveApplication::where('reason', 'HR submitted leave')->firstOrFail();
    $hrPersonalApplication = LeaveApplication::where('reason', 'HR personal leave')->firstOrFail();
    $this->actingAs($hr)
        ->get(route('leaves.index', ['draw' => 1, 'start' => 0, 'length' => 10]), [
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json',
        ])
        ->assertOk()
        ->assertJsonFragment(['employee' => $employee->name])
        ->assertSee('Approve');

    $this->post(route('leaves.review', $hrPersonalApplication), [
        'status' => 'Approved',
    ])->assertForbidden();

    $this->post(route('leaves.review', $hrApplication), [
        'status' => 'Approved',
        'decision_note' => 'Approved by HR',
    ])->assertRedirect(route('leaves.index'));

    $this->assertDatabaseHas('leave_applications', [
        'id' => $hrApplication->id,
        'status' => 'Approved',
        'reviewer_id' => $hr->id,
        'decision_note' => 'Approved by HR',
    ]);

    $this->assertDatabaseHas('leave_applications', [
        'user_id' => $employee->id,
        'reason' => 'Admin submitted leave',
        'status' => 'Pending',
    ]);

    $this->actingAs($hr)
        ->post(route('leaves.store'), [
            'user_id' => $admin->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => '2027-05-01',
            'end_date' => '2027-05-02',
            'reason' => 'Privileged account leave',
        ])
        ->assertSessionHasErrors('user_id');

    $this->actingAs($employee)
        ->post(route('leaves.store'), [
            'user_id' => $admin->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => '2027-06-01',
            'end_date' => '2027-06-02',
            'reason' => 'Forged owner',
        ])
        ->assertSessionHasErrors('user_id');
});

test('employees can edit only their own pending leave applications', function () {
    $leaveType = LeaveType::create(['name' => 'Annual Leave', 'status' => 'Active']);
    $employee = User::factory()->create();
    $otherEmployee = User::factory()->create();
    $application = LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $employee->id,
        'start_date' => '2027-07-01',
        'end_date' => '2027-07-02',
        'reason' => 'Original reason',
        'status' => 'Pending',
    ]);
    $otherApplication = LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $otherEmployee->id,
        'start_date' => '2027-08-01',
        'end_date' => '2027-08-02',
        'reason' => 'Another employee',
        'status' => 'Pending',
    ]);

    $this->actingAs($employee)
        ->get(route('leaves.edit', $application))
        ->assertOk()
        ->assertSee('Edit Leave Application')
        ->assertSee('data-flatpickr="datetime"', false);

    $tableResponse = $this->get(route('leaves.index', ['draw' => 1, 'start' => 0, 'length' => 10]), [
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'application/json',
    ])->assertOk();

    expect($tableResponse->json('data.0.edit'))->toContain(route('leaves.edit', $application));

    $this->put(route('leaves.update', $application), [
        'leave_type_id' => $leaveType->id,
        'start_date' => '2027-07-03 08:15',
        'end_date' => '2027-07-04 15:30',
        'reason' => 'Updated reason',
    ])->assertRedirect(route('leaves.index'));

    $this->assertDatabaseHas('leave_applications', [
        'id' => $application->id,
        'start_date' => '2027-07-03 08:15:00',
        'end_date' => '2027-07-04 15:30:00',
        'reason' => 'Updated reason',
        'status' => 'Pending',
    ]);

    $this->get(route('leaves.edit', $otherApplication))->assertForbidden();
    $this->put(route('leaves.update', $otherApplication), [
        'leave_type_id' => $leaveType->id,
        'start_date' => '2027-08-03',
        'end_date' => '2027-08-04',
        'reason' => 'Unauthorized update',
    ])->assertForbidden();

    $application->update(['status' => 'Approved']);
    $this->get(route('leaves.edit', $application))->assertForbidden();
});

test('admins and HR can edit employees pending leave applications', function () {
    $admin = createLeaveAdmin();
    $hr = createLeaveHr();
    $employee = User::factory()->create();
    $leaveType = LeaveType::create(['name' => 'Annual Leave', 'status' => 'Active']);
    $application = LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $employee->id,
        'start_date' => '2027-09-01',
        'end_date' => '2027-09-02',
        'reason' => 'Personal matter',
        'status' => 'Pending',
    ]);

    foreach ([$admin, $hr] as $reviewer) {
        $this->actingAs($reviewer)
            ->get(route('leaves.edit', $application))
            ->assertOk()
            ->assertSee($employee->name);
    }

    $this->actingAs($hr)
        ->put(route('leaves.update', $application), [
            'leave_type_id' => $leaveType->id,
            'start_date' => '2027-09-03',
            'end_date' => '2027-09-04',
            'reason' => 'Updated by HR',
        ])
        ->assertRedirect(route('leaves.index'));

    expect($application->fresh()->reason)->toBe('Updated by HR');
});

test('annual leave limits count pending and approved days per user', function () {
    $leaveType = LeaveType::create([
        'name' => 'Annual Leave',
        'status' => 'Active',
        'annual_limit_days' => 5,
    ]);
    $employee = User::factory()->create();
    $pendingApplication = LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $employee->id,
        'start_date' => '2027-01-01',
        'end_date' => '2027-01-03',
        'reason' => 'Pending request',
        'status' => 'Pending',
    ]);
    LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $employee->id,
        'start_date' => '2027-02-01',
        'end_date' => '2027-02-02',
        'reason' => 'Approved request',
        'status' => 'Approved',
    ]);

    $this->actingAs($employee)
        ->from(route('leaves.create'))
        ->post(route('leaves.store'), [
            'leave_type_id' => $leaveType->id,
            'start_date' => '2027-03-01',
            'end_date' => '2027-03-01',
            'reason' => 'Over quota',
        ])
        ->assertRedirect(route('leaves.create'))
        ->assertSessionHasErrors('start_date');

    $this->from(route('leaves.edit', $pendingApplication))
        ->put(route('leaves.update', $pendingApplication), [
            'leave_type_id' => $leaveType->id,
            'start_date' => '2027-01-01',
            'end_date' => '2027-01-06',
            'reason' => 'Over quota after edit',
        ])
        ->assertRedirect(route('leaves.edit', $pendingApplication))
        ->assertSessionHasErrors('start_date');

    $anotherEmployee = User::factory()->create();
    $this->actingAs($anotherEmployee)
        ->post(route('leaves.store'), [
            'leave_type_id' => $leaveType->id,
            'start_date' => '2027-03-01',
            'end_date' => '2027-03-05',
            'reason' => 'Separate quota',
        ])
        ->assertRedirect(route('leaves.index'));
});

test('leave limits are calculated separately for each calendar year', function () {
    $leaveType = LeaveType::create([
        'name' => 'Personal Leave',
        'status' => 'Active',
        'annual_limit_days' => 1,
    ]);
    $employee = User::factory()->create();
    LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $employee->id,
        'start_date' => '2027-12-31',
        'end_date' => '2028-01-01',
        'reason' => 'Year end leave',
        'status' => 'Pending',
    ]);

    $this->actingAs($employee)
        ->from(route('leaves.create'))
        ->post(route('leaves.store'), [
            'leave_type_id' => $leaveType->id,
            'start_date' => '2028-01-02',
            'end_date' => '2028-01-02',
            'reason' => 'Exceeds 2028 limit',
        ])
        ->assertRedirect(route('leaves.create'))
        ->assertSessionHasErrors('start_date');

    $this->post(route('leaves.store'), [
        'leave_type_id' => $leaveType->id,
        'start_date' => '2029-01-01',
        'end_date' => '2029-01-01',
        'reason' => 'New calendar year',
    ])->assertRedirect(route('leaves.index'));
});

test('leave applications can be filtered by employee or HR name and overlapping date range', function () {
    $admin = createLeaveAdmin();
    $hrRole = Role::create(['name' => 'HR', 'guard_name' => 'web']);
    $hr = User::factory()->create(['name' => 'Henry HR']);
    $hr->assignRole($hrRole);
    $employee = User::factory()->create(['name' => 'Emily Employee']);
    $leaveType = LeaveType::create(['name' => 'Annual Leave', 'status' => 'Active']);
    $hrApplication = LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $hr->id,
        'start_date' => '2027-01-01',
        'end_date' => '2027-01-10',
        'reason' => 'HR leave',
        'status' => 'Pending',
    ]);
    LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $hr->id,
        'start_date' => '2027-01-05 09:00',
        'end_date' => '2027-01-05 11:00',
        'reason' => 'Morning leave',
        'status' => 'Pending',
    ]);
    LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $employee->id,
        'start_date' => '2027-01-20',
        'end_date' => '2027-01-25',
        'reason' => 'Employee leave',
        'status' => 'Pending',
    ]);

    $this->actingAs($admin);
    request()->merge([
        'name' => 'Henry',
        'from_date' => '2027-01-05 12:00',
        'to_date' => '2027-01-05 13:00',
    ]);

    expect(app(LeaveApplicationsDataTable::class)->query(new LeaveApplication)->pluck('id')->all())
        ->toBe([$hrApplication->id]);
});

test('invalid date ranges and overlapping active applications are rejected', function () {
    $leaveType = LeaveType::create(['name' => 'Annual Leave', 'status' => 'Active']);
    $employee = User::factory()->create();
    $this->actingAs($employee);

    $this->from(route('leaves.create'))
        ->post(route('leaves.store'), [
            'leave_type_id' => $leaveType->id,
            'start_date' => '2027-04-04',
            'end_date' => '2027-04-03',
            'reason' => 'Invalid order',
        ])
        ->assertRedirect(route('leaves.create'))
        ->assertSessionHasErrors('end_date');

    LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $employee->id,
        'start_date' => '2027-05-10',
        'end_date' => '2027-05-14',
        'reason' => 'Existing request',
        'status' => 'Pending',
    ]);

    $this->from(route('leaves.create'))
        ->post(route('leaves.store'), [
            'leave_type_id' => $leaveType->id,
            'start_date' => '2027-05-14',
            'end_date' => '2027-05-18',
            'reason' => 'Overlapping request',
        ])
        ->assertRedirect(route('leaves.create'))
        ->assertSessionHasErrors('start_date');

    expect(LeaveApplication::where('user_id', $employee->id)->count())->toBe(1);
});

test('admins can review applications and employees cannot review', function () {
    $admin = createLeaveAdmin();
    $employee = User::factory()->create();
    $leaveType = LeaveType::create(['name' => 'Annual Leave', 'status' => 'Active']);
    $application = LeaveApplication::create([
        'leave_type_id' => $leaveType->id,
        'user_id' => $employee->id,
        'start_date' => '2027-06-01',
        'end_date' => '2027-06-02',
        'reason' => 'Personal matter',
        'status' => 'Pending',
    ]);

    $this->actingAs($employee)
        ->post(route('leaves.review', $application), ['status' => 'Approved'])
        ->assertForbidden();

    $this->actingAs($admin)
        ->get(route('leaves.index'))
        ->assertOk()
        ->assertSee('leave-applications-table')
        ->assertSee('Employee')
        ->assertSee('Review')
        ->assertSee('leave-name-filter')
        ->assertSee('leave-from-date')
        ->assertSee('data-flatpickr="datetime"', false);

    $this->get(route('leaves.index', ['draw' => 1, 'start' => 0, 'length' => 10]), [
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'application/json',
    ])
        ->assertOk()
        ->assertJsonPath('recordsTotal', 1)
        ->assertJsonFragment(['employee' => $employee->name])
        ->assertJsonFragment(['reason' => 'Personal matter'])
        ->assertSee('bg-yellow-100')
        ->assertSee('bg-green-600')
        ->assertSee('Approve')
        ->assertSee('Reject');

    $this->post(route('leaves.review', $application), [
        'status' => 'Rejected',
        'decision_note' => 'Insufficient coverage',
    ])->assertRedirect(route('leaves.index'));

    $this->assertDatabaseHas('leave_applications', [
        'id' => $application->id,
        'status' => 'Rejected',
        'reviewer_id' => $admin->id,
        'decision_note' => 'Insufficient coverage',
    ]);
    expect($application->fresh()->reviewed_at)->not->toBeNull();
});
