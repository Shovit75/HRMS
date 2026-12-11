<?php

namespace App\DataTables;

use App\Models\EmployeePayrollProfile;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EmployeePayrollProfilesDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('employee', fn (EmployeePayrollProfile $profile) => e($profile->user->name))
            ->addColumn('monthly_gross', fn (EmployeePayrollProfile $profile) => '₹ '.number_format($profile->monthlyGross(), 2))
            ->editColumn('effective_from', fn (EmployeePayrollProfile $profile) => $profile->effective_from->format('d M Y'))
            ->addColumn('actions', fn (EmployeePayrollProfile $profile) => '<a href="'.route('payroll.profiles.edit', $profile).'" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">Edit</a>')
            ->rawColumns(['actions']);
    }

    public function query(EmployeePayrollProfile $model)
    {
        return $model->newQuery()->with('user')->orderBy('user_id');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('payroll-profiles-table')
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
            Column::make('work_state')->title('Work state')->orderable(false),
            Column::computed('monthly_gross')->title('Monthly gross')->orderable(false),
            Column::make('effective_from')->title('Effective from')->orderable(false),
            Column::computed('actions')->title('Actions')->exportable(false)->printable(false)->orderable(false),
        ];
    }

    protected function filename(): string
    {
        return 'Employee_Payroll_Profiles_'.date('YmdHis');
    }
}
