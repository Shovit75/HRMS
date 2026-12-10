<?php

use App\DataTables\AttendancesDataTable;
use App\Models\Attendance;
use App\Models\User;
use Spatie\Permission\Models\Role;

function createAttendanceAdmin(): User
{
    $role = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
    $admin = User::factory()->create();
    $admin->assignRole($role);

    return $admin;
}

test('employees can repeat check-in and check-out sessions', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->post(route('attendances.check-out'))
        ->assertRedirect(route('attendances.index'))
        ->assertSessionHas('error');

    $this->post(route('attendances.check-in'))
        ->assertRedirect(route('attendances.index'))
        ->assertSessionHas('success');

    $attendance = Attendance::where('user_id', $user->id)->firstOrFail();
    expect($attendance->status)->toBe('Present')
        ->and($attendance->check_in)->not->toBeNull()
        ->and($attendance->check_out)->toBeNull();

    $this->post(route('attendances.check-in'))
        ->assertSessionHas('error');
    $this->post(route('attendances.check-out'))
        ->assertSessionHas('success');

    $checkout = $attendance->fresh()->check_out;
    expect($checkout)->not->toBeNull();

    $this->post(route('attendances.check-out'))
        ->assertSessionHas('error');

    $this->post(route('attendances.check-in'))
        ->assertSessionHas('success');

    $secondAttendance = Attendance::where('user_id', $user->id)
        ->whereDate('date', today())
        ->where('id', '!=', $attendance->id)
        ->firstOrFail();

    $this->post(route('attendances.check-out'))
        ->assertSessionHas('success');

    expect(Attendance::where('user_id', $user->id)->whereDate('date', today())->count())->toBe(2)
        ->and($attendance->fresh()->check_out->equalTo($checkout))->toBeTrue();
    expect($secondAttendance->fresh()->check_out)->not->toBeNull();
});

test('employees see only their own personal attendance history', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    Attendance::create(['user_id' => $user->id, 'date' => today(), 'status' => 'Present']);
    Attendance::create(['user_id' => $other->id, 'date' => today(), 'status' => 'Late']);

    $this->actingAs($user)
        ->get(route('attendances.index'))
        ->assertOk()
        ->assertSee('My Attendance')
        ->assertSee('Attendance History')
        ->assertSee('bg-green-100', false)
        ->assertDontSee('Late');
});

test('admins can view all attendance and change status while employees cannot', function () {
    $admin = createAttendanceAdmin();
    $employee = User::factory()->create();
    $attendance = Attendance::create([
        'user_id' => $employee->id,
        'date' => today(),
        'status' => 'Present',
    ]);

    $this->actingAs($admin)
        ->get(route('attendances.index'))
        ->assertOk()
        ->assertSee('attendances-table')
        ->assertDontSee('My Attendance')
        ->assertSee('Employee or HR name')
        ->assertSee('attendance-from-date')
        ->assertSee('data-flatpickr="datetime"', false);

    $this->post(route('attendances.check-in'))->assertForbidden();
    $this->post(route('attendances.check-out'))->assertForbidden();

    $this->get(route('attendances.index', ['draw' => 1, 'start' => 0, 'length' => 10]), [
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'application/json',
    ])
        ->assertOk()
        ->assertJsonPath('recordsTotal', 1)
        ->assertJsonPath('data.0.employee', $employee->name)
        ->assertSee('bg-green-100', false);

    $this->patch(route('attendances.update-status', $attendance), ['status' => 'Half Day'])
        ->assertRedirect(route('attendances.index'));
    expect($attendance->fresh()->status)->toBe('Half Day');

    $this->patch(route('attendances.update-status', $attendance), ['status' => 'Unknown'])
        ->assertSessionHasErrors('status');

    $this->actingAs($employee)
        ->patch(route('attendances.update-status', $attendance), ['status' => 'Absent'])
        ->assertForbidden();
    expect($attendance->fresh()->status)->toBe('Half Day');
});

test('admins can create attendance for employees and HR accounts', function () {
    $admin = createAttendanceAdmin();
    $managerRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
    $employee = User::factory()->create();
    $employee->assignRole($managerRole);
    $hrRole = Role::create(['name' => 'HR', 'guard_name' => 'web']);
    $hr = User::factory()->create();
    $hr->assignRole($hrRole);

    $this->actingAs($admin)
        ->get(route('attendances.create'))
        ->assertOk()
        ->assertSee($employee->name)
        ->assertSee($hr->name)
        ->assertSee('data-flatpickr="date"', false)
        ->assertSee('data-flatpickr="datetime"', false)
        ->assertDontSee('<option value="'.$admin->id.'"', false);

    $this->post(route('attendances.store'), [
        'user_id' => $employee->id,
        'date' => today()->toDateString(),
        'status' => 'Present',
        'check_in' => now()->subHour()->format('Y-m-d H:i'),
        'check_out' => now()->format('Y-m-d H:i'),
    ])->assertRedirect(route('attendances.index'));

    $this->post(route('attendances.store'), [
        'user_id' => $hr->id,
        'date' => today()->toDateString(),
        'status' => 'Absent',
    ])->assertRedirect(route('attendances.index'));

    $this->actingAs($hr)
        ->post(route('attendances.store'), [
            'user_id' => $employee->id,
            'date' => today()->toDateString(),
            'status' => 'Late',
            'check_in' => now()->subMinutes(20)->format('Y-m-d H:i'),
            'check_out' => now()->subMinutes(10)->format('Y-m-d H:i'),
        ])
        ->assertRedirect(route('attendances.index'));

    $this->assertDatabaseHas('attendances', [
        'user_id' => $employee->id,
        'status' => 'Present',
    ]);
    $this->assertDatabaseHas('attendances', [
        'user_id' => $hr->id,
        'status' => 'Absent',
        'check_in' => null,
        'check_out' => null,
    ]);

    $this->from(route('attendances.create'))
        ->post(route('attendances.store'), [
            'user_id' => $admin->id,
            'date' => today()->toDateString(),
            'status' => 'Absent',
        ])
        ->assertRedirect(route('attendances.create'))
        ->assertSessionHasErrors('user_id');
});

test('only admins and HR can create attendance and open sessions cannot be duplicated', function () {
    $hrRole = Role::create(['name' => 'HR', 'guard_name' => 'web']);
    $hr = User::factory()->create();
    $hr->assignRole($hrRole);
    $employee = User::factory()->create();
    $openAttendance = Attendance::create([
        'user_id' => $employee->id,
        'date' => today(),
        'check_in' => now(),
        'status' => 'Present',
    ]);

    $this->actingAs($employee)
        ->get(route('attendances.create'))
        ->assertForbidden();

    $this->actingAs($hr)
        ->from(route('attendances.create'))
        ->post(route('attendances.store'), [
            'user_id' => $employee->id,
            'date' => today()->toDateString(),
            'status' => 'Present',
            'check_in' => now()->format('Y-m-d H:i'),
        ])
        ->assertRedirect(route('attendances.create'))
        ->assertSessionHasErrors('check_in');

    expect(Attendance::where('user_id', $employee->id)->count())->toBe(1)
        ->and($openAttendance->fresh()->check_out)->toBeNull();
});

test('admins can edit HR attendance but HR cannot edit admin attendance', function () {
    $admin = createAttendanceAdmin();
    $hrRole = Role::create(['name' => 'HR', 'guard_name' => 'web']);
    $hr = User::factory()->create();
    $hr->assignRole($hrRole);
    $employee = User::factory()->create();

    $hrAttendance = Attendance::create([
        'user_id' => $hr->id,
        'date' => today(),
        'check_in' => now()->subHour(),
        'status' => 'Present',
    ]);
    $adminAttendance = Attendance::create([
        'user_id' => $admin->id,
        'date' => today(),
        'check_in' => now()->subHour(),
        'status' => 'Present',
    ]);
    $employeeAttendance = Attendance::create([
        'user_id' => $employee->id,
        'date' => today(),
        'check_in' => now()->subHour(),
        'status' => 'Present',
    ]);

    $this->actingAs($admin)
        ->get(route('attendances.edit', $hrAttendance))
        ->assertOk()
        ->assertSee($hr->name)
        ->assertSee('data-flatpickr="datetime"', false);

    $this->put(route('attendances.update', $hrAttendance), [
        'date' => today()->toDateString(),
        'status' => 'Late',
        'check_in' => now()->subHour()->format('Y-m-d H:i'),
        'check_out' => now()->subMinutes(30)->format('Y-m-d H:i'),
    ])->assertRedirect(route('attendances.index'));

    expect($hrAttendance->fresh()->status)->toBe('Late');

    $this->actingAs($hr)
        ->get(route('attendances.edit', $adminAttendance))
        ->assertForbidden();

    $this->put(route('attendances.update', $adminAttendance), [
        'date' => today()->toDateString(),
        'status' => 'Late',
        'check_in' => now()->subHour()->format('Y-m-d H:i'),
    ])->assertForbidden();

    $this->patch(route('attendances.update-status', $adminAttendance), ['status' => 'Absent'])
        ->assertForbidden();

    $this->get(route('attendances.edit', $employeeAttendance))->assertOk();
    $this->put(route('attendances.update', $employeeAttendance), [
        'date' => today()->toDateString(),
        'status' => 'Half Day',
        'check_in' => now()->subHour()->format('Y-m-d H:i'),
    ])->assertRedirect(route('attendances.index'));

    expect($employeeAttendance->fresh()->status)->toBe('Half Day');

    $tableResponse = $this->get(route('attendances.index', ['draw' => 1, 'start' => 0, 'length' => 10]), [
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'application/json',
    ])->assertOk();
    $rows = collect($tableResponse->json('data'))->keyBy('employee');

    expect($rows[$admin->name]['edit'])->toBe('—')
        ->and($rows[$admin->name]['actions'])->toBe('—')
        ->and($rows[$employee->name]['edit'])->toContain(route('attendances.edit', $employeeAttendance));
});

test('HR users can use the attendance check-in and check-out controls', function () {
    $role = Role::create(['name' => 'HR', 'guard_name' => 'web']);
    $hr = User::factory()->create();
    $hr->assignRole($role);

    $this->actingAs($hr)
        ->get(route('attendances.index'))
        ->assertOk()
        ->assertSee('My Attendance')
        ->assertSee('Check In');

    $this->post(route('attendances.check-in'))->assertSessionHas('success');
    $this->post(route('attendances.check-out'))->assertSessionHas('success');

    expect(Attendance::where('user_id', $hr->id)->whereDate('date', today())->count())->toBe(1);
});

test('admin attendance table can be filtered by status name and date', function () {
    $admin = createAttendanceAdmin();
    $present = User::factory()->create(['name' => 'Ellen Employee']);
    $late = User::factory()->create(['name' => 'Henry HR']);
    $hrRole = Role::create(['name' => 'HR', 'guard_name' => 'web']);
    $late->assignRole($hrRole);
    Attendance::create(['user_id' => $present->id, 'date' => today(), 'status' => 'Present']);
    Attendance::create([
        'user_id' => $late->id,
        'date' => today(),
        'check_in' => today()->setTime(15, 30),
        'status' => 'Late',
    ]);

    $this->actingAs($admin);
    request()->merge(['status' => 'Late']);

    expect(app(AttendancesDataTable::class)->query(new Attendance)->pluck('user_id')->all())
        ->toBe([$late->id]);

    Attendance::create([
        'user_id' => $late->id,
        'date' => today()->subDay(),
        'check_in' => today()->subDay()->setTime(15, 30),
        'status' => 'Late',
    ]);
    Attendance::create([
        'user_id' => $late->id,
        'date' => today(),
        'check_in' => today()->setTime(14, 30),
        'status' => 'Late',
    ]);
    request()->merge([
        'status' => null,
        'name' => 'Henry',
        'from_date' => today()->setTime(15, 0)->format('Y-m-d H:i'),
        'to_date' => today()->setTime(16, 0)->format('Y-m-d H:i'),
    ]);

    expect(app(AttendancesDataTable::class)->query(new Attendance)->pluck('user_id')->all())
        ->toBe([$late->id]);
});
