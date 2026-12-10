<?php

namespace App\Http\Controllers;

use App\DataTables\EmailLogDataTable;
use Illuminate\Http\Request;

class EmailLogController extends Controller
{
    public function index(EmailLogDataTable $dataTable){
        if (!auth()->user()->hasAnyRole(['Admin', 'HR'])) {
            abort(403, 'Unauthorized action.');
        }
        return $dataTable->render('backend.email_logs.index');
    }

}
