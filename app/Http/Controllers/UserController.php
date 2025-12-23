<?php

namespace App\Http\Controllers;

use App\DataTables\UsersDataTable;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;


class UserController extends Controller
{
    public function index(UsersDataTable $dataTable){
        $roles = Role::orderBy('name','asc')->get();
        return $dataTable->render('backend.users.index', compact('roles'));
    }

    public function create(){
        $roles = Role::orderBy('name','asc')->get();
        return view('backend.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:users,email',
            'phone' => 'required|numeric|digits:10',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|exists:roles,name',
            'status' => 'required|in:Active,Inactive',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:1024',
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
            ]);
            $user->assignRole($validated['role']);
            if ($request->hasFile('image')) {
                $user->addMedia($request->file('image'))->toMediaCollection('image');
            }
            DB::commit();
            return redirect()->route('users.index')->with('success', 'User created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error($e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating the user.')->withInput();
        }
    }

    public function edit($id){
        $user = User::findOrFail($id);
        $roles = Role::orderBy('name','asc')->get();
        return view('backend.users.edit', compact('user','roles'));
    }

    public function update(Request $request, $id){
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $id,
            'phone'  => 'required|numeric|digits:10',
            'password' => 'nullable|string|min:8|confirmed',
            'role'   => 'required|exists:roles,name',
            'status' => 'required|in:Active,Inactive',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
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
            ]);
            if (!empty($validated['password'])) {
                $user->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }
            $user->syncRoles([$validated['role']]);
            if ($request->hasFile('image')) {
                $user->clearMediaCollection('image');
                $user->addMedia($request->file('image'))->toMediaCollection('image');
            }
            DB::commit();
            return redirect()->route('users.index')->with('success', 'User updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error($e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while updating the user.')->withInput();
        }
    }

    public function delete($id){
        try{
            DB::beginTransaction();
            $user = User::findOrFail($id);
            $user->clearMediaCollection('image');
            $user->delete();
            DB::commit();
            return redirect()->route('users.index')->with('success', 'User deleted successfully!');
        } catch (\Exception $e){
            DB::rollBack();
            \Log::error($e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while deleting the user.')->withInput();
        }
    }

}
