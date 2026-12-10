<?php

namespace App\DataTables;

use App\Models\LeaveType;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class LeaveTypesDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->editColumn('status', function (LeaveType $leaveType) {
                $classes = $leaveType->status === 'Active'
                    ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100'
                    : 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100';

                return '<span class="inline-flex rounded-full px-3 py-1 text-sm font-medium '.$classes.'">'.e($leaveType->status).'</span>';
            })
            ->addColumn('actions', function (LeaveType $leaveType) {
                $editUrl = route('leave-types.edit', $leaveType);
                $deleteUrl = route('leave-types.destroy', $leaveType);

                return '<div class="flex items-center gap-2">'
                    .'<a href="'.$editUrl.'" class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">Edit</a>'
                    .'<button type="button" data-confirm-delete data-delete-url="'.$deleteUrl.'" data-delete-name="'.e($leaveType->name).'" class="rounded-md bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">Delete</button>'
                    .'</div>';
            })
            ->rawColumns(['status', 'actions']);
    }

    public function query(LeaveType $model)
    {
        return $model->newQuery()
            ->withCount('applications')
            ->orderBy('name');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('leave-types-table')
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
            Column::make('name')->title('Leave type'),
            Column::make('description')->title('Description')->orderable(false),
            Column::make('annual_limit_days')->title('Annual limit (days)')->searchable(false)->orderable(false),
            Column::make('status')->title('Status')->orderable(false),
            Column::make('applications_count')->title('Applications')->searchable(false)->orderable(false),
            Column::computed('actions')->title('Actions')->exportable(false)->printable(false)->orderable(false),
        ];
    }

    protected function filename(): string
    {
        return 'Leave_Types_'.date('YmdHis');
    }
}
