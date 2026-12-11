<?php

namespace App\DataTables;

use App\Models\PayrollRun;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PayrollRunsDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('period', fn (PayrollRun $run) => $run->periodLabel())
            ->editColumn('status', function (PayrollRun $run) {
                $classes = $run->status === 'Finalized'
                    ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100'
                    : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100';

                return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-medium '.$classes.'">'.e($run->status).'</span>';
            })
            ->addColumn('employees', fn (PayrollRun $run) => $run->items_count)
            ->addColumn('actions', fn (PayrollRun $run) => '<a href="'.route('payroll.runs.show', $run).'" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">View</a>')
            ->rawColumns(['status', 'actions']);
    }

    public function query(PayrollRun $model)
    {
        return $model->newQuery()
            ->withCount('items')
            ->orderByDesc('year')
            ->orderByDesc('month');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('payroll-runs-table')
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
            Column::make('status')->title('Status')->orderable(false),
            Column::computed('employees')->title('Employees')->searchable(false)->orderable(false),
            Column::computed('actions')->title('Actions')->exportable(false)->printable(false)->orderable(false),
        ];
    }

    protected function filename(): string
    {
        return 'Payroll_Runs_'.date('YmdHis');
    }
}
