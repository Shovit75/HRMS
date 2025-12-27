<?php

namespace App\Http\Controllers;

use App\DataTables\EmailLogDataTable;
use Illuminate\Http\Request;

class EmailLogController extends Controller
{
    public function index(EmailLogDataTable $dataTable){
        return $dataTable->render('backend.email_logs.index');
    }

}
