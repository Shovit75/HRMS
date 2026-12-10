<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $this->ensureAdmin();
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->withCount('users')
            ->orderBy('name')
            ->paginate(15);
        return view('backend.roles.index', compact('roles'));
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->hasRole('Admin'), 403);
    }
}
