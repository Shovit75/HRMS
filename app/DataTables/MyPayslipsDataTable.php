<?php

namespace App\DataTables;

use App\Models\PayrollItem;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MyPayslipsDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('period', fn (PayrollItem $item) => $item->run->periodLabel())
            ->addColumn('actions', fn (PayrollItem $item) => '<a href="'.route('payroll.payslips.show', $item).'" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">View payslip</a>')
            ->rawColumns(['actions']);
    }

    public function query(PayrollItem $model)
    {
        return $model->newQuery()
            ->join('payroll_runs', 'payroll_items.payroll_run_id', '=', 'payroll_runs.id')
            ->select('payroll_items.*')
            ->with('run')
            ->where('user_id', auth()->id())
            ->where('payroll_runs.status', 'Finalized')
            ->orderByDesc('payroll_runs.year')
            ->orderByDesc('payroll_runs.month');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('my-payslips-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('rtip')
            ->addTableClass('w-full text-sm text-left text-gray-500 dark:text-gray-400')
            ->orderBy(1);
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            Column::computed('period')->title('Payroll period')->orderable(false),
            Column::make('gross_salary')->title('Gross salary')->searchable(false)->orderable(false),
            Column::make('total_deductions')->title('Deductions')->searchable(false)->orderable(false),
            Column::make('net_salary')->title('Net pay')->searchable(false)->orderable(false),
            Column::computed('actions')->title('Actions')->exportable(false)->printable(false)->orderable(false),
        ];
    }

    protected function filename(): string
    {
        return 'My_Payslips_'.date('YmdHis');
    }
}
