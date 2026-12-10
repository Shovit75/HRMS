<?php

namespace App\Http\Controllers;

use App\DataTables\LeaveApplicationsDataTable;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LeaveApplicationController extends Controller
{
    public function index(LeaveApplicationsDataTable $dataTable)
    {
        $canManageAllLeaves = auth()->user()->hasAnyRole(['Admin', 'HR']);

        return $dataTable->render('backend.leaves.index', compact('canManageAllLeaves'));
    }

    public function create()
    {
        $leaveTypes = LeaveType::query()
            ->where('status', 'Active')
            ->orderBy('name')
            ->get();
        $canCreateForEmployees = auth()->user()->hasAnyRole(['Admin', 'HR']);
        $employees = $canCreateForEmployees
            ? User::query()
                ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
                ->orderBy('name')
                ->get()
            : collect();

        return view('backend.leaves.create', compact('leaveTypes', 'canCreateForEmployees', 'employees'));
    }

    public function store(Request $request)
    {
        $canCreateForEmployees = auth()->user()->hasAnyRole(['Admin', 'HR']);

        $validated = $request->validate([
            'user_id' => $canCreateForEmployees
                ? ['required', 'integer', Rule::exists('users', 'id')]
                : ['prohibited'],
            'leave_type_id' => [
                'required',
                'integer',
                Rule::exists('leave_types', 'id')->where('status', 'Active'),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:5000'],
        ]);

        $employeeId = $validated['user_id'] ?? auth()->id();

        if ($canCreateForEmployees && ! User::query()
            ->whereKey($employeeId)
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
            ->exists()) {
            throw ValidationException::withMessages([
                'user_id' => 'Select an employee or HR account.',
            ]);
        }

        DB::transaction(function () use ($employeeId, $validated) {
            User::query()->whereKey($employeeId)->lockForUpdate()->firstOrFail();
            $this->ensureNoOverlap($employeeId, $validated['start_date'], $validated['end_date']);
            $this->ensureWithinAnnualLimit($employeeId, $validated['leave_type_id'], $validated['start_date'], $validated['end_date']);

            LeaveApplication::create([
                ...$validated,
                'user_id' => $employeeId,
                'status' => 'Pending',
            ]);
        });

        return redirect()->route('leaves.index')->with('success', 'Leave application submitted successfully.');
    }

    public function edit(LeaveApplication $leaveApplication)
    {
        $this->ensureCanEdit($leaveApplication);

        $leaveTypes = LeaveType::query()
            ->where(function ($query) use ($leaveApplication) {
                $query->where('status', 'Active')
                    ->orWhere('id', $leaveApplication->leave_type_id);
            })
            ->orderBy('name')
            ->get();

        return view('backend.leaves.edit', compact('leaveApplication', 'leaveTypes'));
    }

    public function update(Request $request, LeaveApplication $leaveApplication)
    {
        $this->ensureCanEdit($leaveApplication);

        $validated = $request->validate([
            'leave_type_id' => [
                'required',
                'integer',
                Rule::exists('leave_types', 'id')->where(fn ($query) => $query
                    ->where('status', 'Active')
                    ->orWhere('id', $leaveApplication->leave_type_id)),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($leaveApplication, $validated) {
            User::query()->whereKey($leaveApplication->user_id)->lockForUpdate()->firstOrFail();
            $this->ensureNoOverlap(
                $leaveApplication->user_id,
                $validated['start_date'],
                $validated['end_date'],
                $leaveApplication->id,
            );
            $this->ensureWithinAnnualLimit(
                $leaveApplication->user_id,
                $validated['leave_type_id'],
                $validated['start_date'],
                $validated['end_date'],
                $leaveApplication->id,
            );

            $leaveApplication->update($validated);
        });

        return redirect()->route('leaves.index')->with('success', 'Leave application updated successfully.');
    }

    public function review(Request $request, LeaveApplication $leaveApplication)
    {
        $reviewer = auth()->user();
        abort_unless($reviewer->hasAnyRole(['Admin', 'HR']), 403);
        abort_if(
            $reviewer->hasRole('HR') && ! $reviewer->hasRole('Admin') && $leaveApplication->user_id === $reviewer->id,
            403,
        );

        $validated = $request->validate([
            'status' => ['required', Rule::in(['Approved', 'Rejected'])],
            'decision_note' => ['nullable', 'string', 'max:5000'],
        ]);

        if ($leaveApplication->status !== 'Pending') {
            return redirect()->route('leaves.index')->with('error', 'This application has already been reviewed.');
        }

        $leaveApplication->update([
            'status' => $validated['status'],
            'reviewer_id' => auth()->id(),
            'reviewed_at' => now(),
            'decision_note' => $validated['decision_note'] ?? null,
        ]);

        return redirect()->route('leaves.index')->with('success', 'Leave application '.$validated['status'].'.');
    }

    private function ensureNoOverlap(int $userId, string $startDate, string $endDate, ?int $excludeApplicationId = null): void
    {
        $overlapExists = LeaveApplication::query()
            ->where('user_id', $userId)
            ->whereIn('status', ['Pending', 'Approved'])
            ->when($excludeApplicationId, fn ($query) => $query->where('id', '!=', $excludeApplicationId))
            ->where('start_date', '<=', $endDate)
            ->where('end_date', '>=', $startDate)
            ->exists();

        if ($overlapExists) {
            throw ValidationException::withMessages([
                'start_date' => 'These dates overlap another pending or approved leave application. Please select different dates or wait for the previous application to be reviewed.',
            ]);
        }
    }

    private function ensureWithinAnnualLimit(
        int $userId,
        int $leaveTypeId,
        string $startDate,
        string $endDate,
        ?int $excludeApplicationId = null,
    ): void {
        $leaveType = LeaveType::query()->findOrFail($leaveTypeId);
        $daysByYear = [];

        $applications = LeaveApplication::query()
            ->where('user_id', $userId)
            ->where('leave_type_id', $leaveTypeId)
            ->whereIn('status', ['Pending', 'Approved'])
            ->when($excludeApplicationId, fn ($query) => $query->where('id', '!=', $excludeApplicationId))
            ->get(['start_date', 'end_date']);

        foreach ($applications as $application) {
            foreach ($this->daysByCalendarYear($application->start_date, $application->end_date) as $year => $days) {
                $daysByYear[$year] = ($daysByYear[$year] ?? 0) + $days;
            }
        }

        foreach ($this->daysByCalendarYear($startDate, $endDate) as $year => $requestedDays) {
            $alreadyReserved = $daysByYear[$year] ?? 0;

            if ($alreadyReserved + $requestedDays > $leaveType->annual_limit_days) {
                throw ValidationException::withMessages([
                    'start_date' => "This request exceeds the {$leaveType->name} limit of {$leaveType->annual_limit_days} days for {$year}. {$alreadyReserved} days are already in status of pending or approved.",
                ]);
            }
        }
    }

    private function daysByCalendarYear(Carbon|string $startDate, Carbon|string $endDate): array
    {
        $start = ($startDate instanceof Carbon ? $startDate->copy() : Carbon::parse($startDate))->startOfDay();
        $end = ($endDate instanceof Carbon ? $endDate->copy() : Carbon::parse($endDate))->startOfDay();
        $daysByYear = [];

        for ($year = $start->year; $year <= $end->year; $year++) {
            $yearStart = $start->copy()->setDate($year, 1, 1);
            $yearEnd = $start->copy()->setDate($year, 12, 31);
            $periodStart = $start->greaterThan($yearStart) ? $start->copy() : $yearStart;
            $periodEnd = $end->lessThan($yearEnd) ? $end->copy() : $yearEnd;

            $daysByYear[$year] = (int) $periodStart->diffInDays($periodEnd) + 1;
        }

        return $daysByYear;
    }

    private function ensureCanEdit(LeaveApplication $leaveApplication): void
    {
        $user = auth()->user();
        $canManageAllLeaves = $user->hasAnyRole(['Admin', 'HR']);

        abort_unless($canManageAllLeaves || $leaveApplication->user_id === $user->id, 403);
        abort_unless($leaveApplication->status === 'Pending', 403);
    }
}
