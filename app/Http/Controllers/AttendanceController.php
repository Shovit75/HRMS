<?php

namespace App\Http\Controllers;

use App\DataTables\AttendancesDataTable;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    private const STATUSES = ['Present', 'Late', 'Half Day', 'Absent'];

    public function index(AttendancesDataTable $dataTable)
    {
        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            return $dataTable->render('backend.attendances.index', ['canSelfAttend' => false]);
        }

        $today = now()->toDateString();
        $todayAttendances = Attendance::where('user_id', auth()->id())
            ->whereDate('date', $today)
            ->orderBy('check_in')
            ->get();
        $openAttendance = Attendance::where('user_id', auth()->id())
            ->whereNotNull('check_in')
            ->whereNull('check_out')
            ->latest('check_in')
            ->first();
        $attendances = Attendance::where('user_id', auth()->id())
            ->orderByDesc('date')
            ->orderByDesc('check_in')
            ->paginate(15);

        if ($user->hasRole('HR')) {
            return $dataTable->render('backend.attendances.index', [
                'canSelfAttend' => true,
                'todayAttendances' => $todayAttendances,
                'openAttendance' => $openAttendance,
            ]);
        }

        return view('attendances.index', compact('todayAttendances', 'openAttendance', 'attendances'));
    }

    public function create()
    {
        $this->ensureAdminOrHr();

        $employees = User::query()
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
            ->orderBy('name')
            ->get();

        return view('backend.attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $this->ensureAdminOrHr();

        $validatedUser = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')],
        ]);
        $userId = (int) $validatedUser['user_id'];

        if (! User::query()
            ->whereKey($userId)
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
            ->exists()) {
            throw ValidationException::withMessages([
                'user_id' => 'Select an employee or HR account.',
            ]);
        }

        $validated = $this->validateAttendanceDetails($request);
        $attendance = $this->saveAttendance($userId, $validated);

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance created for '.$attendance->user->name.'.');
    }

    public function edit(Attendance $attendance)
    {
        $this->ensureCanManageAttendance($attendance);

        return view('backend.attendances.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $this->ensureCanManageAttendance($attendance);

        $validated = $this->validateAttendanceDetails($request);
        $this->saveAttendance($attendance->user_id, $validated, $attendance);

        return redirect()->route('attendances.index')->with('success', 'Attendance updated.');
    }

    public function checkIn()
    {
        abort_if(auth()->user()->hasRole('Admin'), 403);

        $today = now()->toDateString();
        $checkedInAt = now();

        $checkedIn = DB::transaction(function () use ($today, $checkedInAt) {
            User::query()->whereKey(auth()->id())->lockForUpdate()->firstOrFail();

            if (Attendance::where('user_id', auth()->id())
                ->whereNotNull('check_in')
                ->whereNull('check_out')
                ->exists()) {
                return false;
            }

            Attendance::create([
                'user_id' => auth()->id(),
                'date' => $today,
                'check_in' => $checkedInAt,
                'status' => 'Present',
            ]);

            return true;
        });

        if (! $checkedIn) {
            return redirect()->route('attendances.index')
                ->with('error', 'You already have an open attendance session. Check out before checking in again.');
        }

        return redirect()->route('attendances.index')->with('success', 'Checked in successfully.');
    }

    public function checkOut()
    {
        abort_if(auth()->user()->hasRole('Admin'), 403);

        $attendance = Attendance::where('user_id', auth()->id())
            ->whereNotNull('check_in')
            ->whereNull('check_out')
            ->latest('check_in')
            ->first();

        if (! $attendance) {
            return redirect()->route('attendances.index')->with('error', 'You need an open check-in session before checking out.');
        }

        $checkedOutAt = now();
        $updated = Attendance::whereKey($attendance->id)
            ->whereNotNull('check_in')
            ->whereNull('check_out')
            ->update(['check_out' => $checkedOutAt, 'updated_at' => $checkedOutAt]);

        if (! $updated) {
            return redirect()->route('attendances.index')->with('error', 'You need an open check-in session before checking out.');
        }

        return redirect()->route('attendances.index')->with('success', 'Checked out successfully.');
    }

    public function updateStatus(Request $request, Attendance $attendance)
    {
        $this->ensureCanManageAttendance($attendance);

        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $attendance->update(['status' => $validated['status']]);

        return redirect()->route('attendances.index')->with('success', 'Attendance status updated.');
    }

    private function ensureAdminOrHr(): void
    {
        abort_unless(auth()->user()->hasAnyRole(['Admin', 'HR']), 403);
    }

    private function ensureCanManageAttendance(Attendance $attendance): void
    {
        $this->ensureAdminOrHr();

        if (! auth()->user()->hasRole('Admin') && $attendance->user->hasRole('Admin')) {
            abort(403);
        }
    }

    private function validateAttendanceDetails(Request $request): array
    {
        $isAbsent = $request->input('status') === 'Absent';
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'check_in' => $isAbsent ? ['nullable', 'date'] : ['required', 'date'],
            'check_out' => ['nullable', 'date', 'after:check_in'],
        ]);

        if (($validated['check_in'] ?? null) && Carbon::parse($validated['check_in'])->toDateString() !== $validated['date']) {
            throw ValidationException::withMessages([
                'check_in' => 'Check-in must be on the selected attendance date.',
            ]);
        }

        return $validated;
    }

    private function saveAttendance(int $userId, array $validated, ?Attendance $attendance = null): Attendance
    {
        return DB::transaction(function () use ($userId, $validated, $attendance) {
            User::query()->whereKey($userId)->lockForUpdate()->firstOrFail();

            if (($validated['check_in'] ?? null) && ! ($validated['check_out'] ?? null)) {
                $hasOpenAttendance = Attendance::query()
                    ->where('user_id', $userId)
                    ->whereNotNull('check_in')
                    ->whereNull('check_out')
                    ->when($attendance, fn ($query) => $query->where('id', '!=', $attendance->id))
                    ->exists();

                if ($hasOpenAttendance) {
                    throw ValidationException::withMessages([
                        'check_in' => 'This employee already has an open attendance session.',
                    ]);
                }
            }

            $attributes = [
                'date' => $validated['date'],
                'check_in' => $validated['check_in'] ?? null,
                'check_out' => $validated['check_out'] ?? null,
                'status' => $validated['status'],
            ];

            if ($attendance) {
                $attendance->update($attributes);

                return $attendance;
            }

            return Attendance::create([
                ...$attributes,
                'user_id' => $userId,
            ]);
        });
    }
}
