<?php

namespace App\DataTables;

use App\Models\PayrollItem;
use App\Models\PayrollRun;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PayrollItemsDataTable extends DataTable
{
    private PayrollRun $run;

    public function forRun(PayrollRun $run): self
    {
        $this->run = $run;

        return $this;
    }

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('employee', fn (PayrollItem $item) => e($item->user->name))
            ->editColumn('gross_salary', fn (PayrollItem $item) => '₹ '.number_format((float) $item->gross_salary, 2))
            ->editColumn('total_deductions', fn (PayrollItem $item) => '₹ '.number_format((float) $item->total_deductions, 2))
            ->editColumn('net_salary', fn (PayrollItem $item) => '₹ '.number_format((float) $item->net_salary, 2))
            ->addColumn('actions', fn (PayrollItem $item) => $this->actions($item))
            ->rawColumns(['actions']);
    }

    public function query(PayrollItem $model)
    {
        return $model->newQuery()
            ->with('user')
            ->where('payroll_run_id', $this->run->id)
            ->orderBy('user_id');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('payroll-items-table')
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
            Column::computed('employee')->title('Employee')->orderable(false),
            Column::make('lop_days')->title('LOP days')->searchable(false)->orderable(false),
            Column::make('gross_salary')->title('Gross')->searchable(false)->orderable(false),
            Column::make('total_deductions')->title('Deductions')->searchable(false)->orderable(false),
            Column::make('net_salary')->title('Net pay')->searchable(false)->orderable(false),
            Column::computed('actions')->title('Actions')->exportable(false)->printable(false)->orderable(false),
        ];
    }

    private function actions(PayrollItem $item): string
    {
        $payslip = '<a href="'.route('payroll.payslips.show', $item).'" class="inline-flex items-center rounded-md bg-gray-700 px-3 py-2 text-sm text-white hover:bg-gray-800">Payslip</a>';

        if ($this->run->status === 'Finalized') {
            return $payslip;
        }

        return '<form method="POST" action="'.route('payroll.items.update', $item).'" class="flex min-w-[250px] items-end gap-2">'
            .'<input type="hidden" name="_token" value="'.e(csrf_token()).'">'
            .'<input type="hidden" name="_method" value="PUT">'
            .'<label class="text-xs">LOP days<input type="number" name="lop_days" min="0" max="'.$item->days_in_month.'" step="0.5" value="'.e($item->lop_days).'" class="mt-1 w-20 rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700"></label>'
            .'<label class="text-xs">TDS<input type="number" name="tds_amount" min="0" step="0.01" value="'.e($item->deduction_lines['TDS'] ?? 0).'" class="mt-1 w-24 rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700"></label>'
            .'<button type="submit" class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">Save</button>'
            .$payslip
            .'</form>';
    }

    protected function filename(): string
    {
        return 'Payroll_Items_'.date('YmdHis');
    }
}
