<?php

namespace App\Http\Controllers;

use App\DataTables\DepartmentsDataTable;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index(DepartmentsDataTable $dataTable)
    {
        $this->ensureAdmin();

        return $dataTable->render('backend.departments.index');
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('backend.departments.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('departments', 'name')],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')->with('success', 'Department created successfully!');
    }

    public function edit(Department $department)
    {
        $this->ensureAdmin();

        return view('backend.departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('departments', 'name')->ignore($department->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')->with('success', 'Department updated successfully!');
    }

    public function destroy(Department $department)
    {
        $this->ensureAdmin();

        if ($department->designations()->exists() || $department->users()->exists()) {
            return redirect()->route('departments.index')
                ->with('error', 'Reassign users and remove designations before deleting this department.');
        }

        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Department deleted successfully!');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['Admin', 'HR']), 403);
    }
}
