<?php

namespace App\Http\Controllers;

use App\DataTables\MyPayslipsDataTable;
use App\Models\PayrollItem;

class PayrollPayslipController extends Controller
{
    public function index(MyPayslipsDataTable $dataTable)
    {
        return $dataTable->render('backend.payroll.payslips.index');
    }

    public function show(PayrollItem $item)
    {
        $item->load(['user', 'run']);
        $user = auth()->user();
        $isPayrollManager = $user?->hasAnyRole(['Admin', 'HR']) ?? false;

        abort_unless(
            $isPayrollManager || ($item->user_id === $user?->id && $item->run->status === 'Finalized'),
            403,
        );

        return view('backend.payroll.payslips.show', ['item' => $item]);
    }
}
