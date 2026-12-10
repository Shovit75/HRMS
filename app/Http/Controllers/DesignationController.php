<?php

namespace App\Http\Controllers;

use App\DataTables\DesignationsDataTable;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DesignationController extends Controller
{
    public function index(DesignationsDataTable $dataTable)
    {
        $this->ensureAdmin();

        return $dataTable->render('backend.designations.index');
    }

    public function create()
    {
        $this->ensureAdmin();

        $departments = Department::orderBy('name')->get();

        return view('backend.designations.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('designations', 'title')->where('department_id', $request->input('department_id')),
            ],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
        ]);

        Designation::create($validated);

        return redirect()->route('designations.index')->with('success', 'Designation created successfully!');
    }

    public function edit(Designation $designation)
    {
        $this->ensureAdmin();

        $departments = Department::orderBy('name')->get();

        return view('backend.designations.edit', compact('designation', 'departments'));
    }

    public function update(Request $request, Designation $designation)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('designations', 'title')
                    ->where('department_id', $request->input('department_id'))
                    ->ignore($designation->id),
            ],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
        ]);

        if ($designation->department_id !== (int) $validated['department_id'] && $designation->users()->exists()) {
            return back()
                ->withErrors(['department_id' => 'Reassign users before moving this designation to another department.'])
                ->withInput();
        }

        $designation->update($validated);

        return redirect()->route('designations.index')->with('success', 'Designation updated successfully!');
    }

    public function destroy(Designation $designation)
    {
        $this->ensureAdmin();

        if ($designation->users()->exists()) {
            return redirect()->route('designations.index')
                ->with('error', 'Reassign users before deleting this designation.');
        }

        $designation->delete();

        return redirect()->route('designations.index')->with('success', 'Designation deleted successfully!');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['Admin', 'HR']), 403);
    }
}
