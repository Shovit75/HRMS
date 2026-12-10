<?php

namespace App\Http\Controllers;

use App\DataTables\RolesDataTable;

class RoleController extends Controller
{
    public function index(RolesDataTable $dataTable)
    {
        $this->ensureAdmin();

        return $dataTable->render('backend.roles.index');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['Admin', 'HR']), 403);
    }
}
