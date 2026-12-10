<?php

namespace App\Http\Controllers;

use App\DataTables\UsersDataTable;
use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(UsersDataTable $dataTable){
        $roles = Role::orderBy('name','asc')->get();
        $departments = Department::orderBy('name')->get();
        $designations = Designation::with('department')->orderBy('title')->get();
        if (! auth()->user()->hasAnyRole(['Admin', 'HR'])) {
            $roles = Role::orderBy('name', 'asc')->whereNotIn('name', ['Admin', 'HR'])->get();
        }
        return $dataTable->render('backend.users.index', compact('roles', 'departments', 'designations'));
    }

    public function create(){
        $roles = Role::orderBy('name','asc')->get();
        $departments = Department::orderBy('name')->get();
        $designations = Designation::with('department')->orderBy('title')->get();
        if (! auth()->user()->hasAnyRole(['Admin', 'HR'])) {
            $roles = Role::orderBy('name', 'asc')->whereNotIn('name', ['Admin', 'HR'])->get();
        }
        return view('backend.users.create', compact('roles', 'departments', 'designations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:users,email',
            'phone' => 'required|numeric|digits:10',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', $this->roleRule()],
            'status' => 'required|in:Active,Inactive',
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'designation_id' => [
                'nullable',
                'integer',
                Rule::exists('designations', 'id')->where('department_id', $request->input('department_id')),
            ],
        ]);
        try{
            DB::beginTransaction();
            $user = User::create([
                'name' => $validated['name'],
                'email_hash' => hash('sha256', strtolower($validated['email'])),
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'status' => $validated['status'],
                'department_id' => $validated['department_id'] ?? null,
                'designation_id' => $validated['designation_id'] ?? null,
            ]);
            $user->assignRole($validated['role']);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error($e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating the user.')->withInput();
        }
        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    public function edit($id){
        $user = User::findOrFail($id);
        $roles = Role::orderBy('name','asc')->get();
        $departments = Department::orderBy('name')->get();
        $designations = Designation::with('department')->orderBy('title')->get();
        if (! auth()->user()->hasAnyRole(['Admin', 'HR'])) {
            $roles = Role::orderBy('name', 'asc')->whereNotIn('name', ['Admin', 'HR'])->get();
        }
        return view('backend.users.edit', compact('user', 'roles', 'departments', 'designations'));
    }

    public function update(Request $request, $id){
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $id,
            'phone'  => 'required|numeric|digits:10',
            'password' => 'nullable|string|min:8|confirmed',
            'role'   => ['required', $this->roleRule()],
            'status' => 'required|in:Active,Inactive',
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'designation_id' => [
                'nullable',
                'integer',
                Rule::exists('designations', 'id')->where('department_id', $request->input('department_id')),
            ],
        ]);
        try{
            DB::beginTransaction();
            $user = User::findOrFail($id);
            $user->update([
                'name'   => $validated['name'],
                'email_hash' => hash('sha256', strtolower($validated['email'])),
                'email'  => $validated['email'],
                'phone'  => $validated['phone'],
                'status' => $validated['status'],
                'department_id' => $validated['department_id'] ?? null,
                'designation_id' => $validated['designation_id'] ?? null,
            ]);
            if (!empty($validated['password'])) {
                $user->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }
            $user->syncRoles([$validated['role']]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error($e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating the user.')->withInput();
        }
        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    public function delete($id){
        try{
            DB::beginTransaction();
            $user = User::findOrFail($id);
            $user->delete();
            DB::commit();
        } catch (\Exception $e){
            DB::rollBack();
            \Log::error($e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while deleting the user.')->withInput();
        }
        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }

    private function roleRule()
    {
        return Rule::exists('roles', 'name')->where(function ($query) {
            $query->where('guard_name', 'web');

            if (! auth()->user()->hasAnyRole(['Admin', 'HR'])) {
                $query->whereNotIn('name', ['Admin', 'HR']);
            }
        });
    }

}
