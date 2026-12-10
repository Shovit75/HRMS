<?php

namespace App\Http\Controllers;

use App\DataTables\LeaveTypesDataTable;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeaveTypeController extends Controller
{
    public function index(LeaveTypesDataTable $dataTable)
    {
        $this->ensureAdmin();

        return $dataTable->render('backend.leave_types.index');
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('backend.leave_types.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('leave_types', 'name')],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'annual_limit_days' => ['required', 'integer', 'min:1', 'max:366'],
        ]);

        LeaveType::create($validated);

        return redirect()->route('leave-types.index')->with('success', 'Leave type created successfully.');
    }

    public function edit(LeaveType $leaveType)
    {
        $this->ensureAdmin();

        return view('backend.leave_types.edit', compact('leaveType'));
    }

    public function update(Request $request, LeaveType $leaveType)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('leave_types', 'name')->ignore($leaveType->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'annual_limit_days' => ['required', 'integer', 'min:1', 'max:366'],
        ]);

        $leaveType->update($validated);

        return redirect()->route('leave-types.index')->with('success', 'Leave type updated successfully.');
    }

    public function destroy(LeaveType $leaveType)
    {
        $this->ensureAdmin();

        if ($leaveType->applications()->exists()) {
            return redirect()->route('leave-types.index')
                ->with('error', 'Leave types with applications cannot be deleted.');
        }

        $leaveType->delete();

        return redirect()->route('leave-types.index')->with('success', 'Leave type deleted successfully.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['Admin', 'HR']), 403);
    }
}
