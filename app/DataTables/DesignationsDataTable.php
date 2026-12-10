<?php

namespace App\DataTables;

use App\Models\Designation;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DesignationsDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('department', function (Designation $designation) {
                return $designation->department?->name ?? '—';
            })
            ->addColumn('actions', function (Designation $designation) {
                $editUrl = route('designations.edit', $designation);
                $deleteUrl = route('designations.destroy', $designation);

                return '<div class="flex items-center gap-2">'
                    .'<a href="'.$editUrl.'" class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">Edit</a>'
                    .'<button type="button" data-confirm-delete data-delete-url="'.$deleteUrl.'" data-delete-name="'.e($designation->title).'" class="rounded-md bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">Delete</button>'
                    .'</div>';
            })
            ->rawColumns(['actions']);
    }

    public function query(Designation $model)
    {
        return $model->newQuery()
            ->with('department')
            ->orderBy('title');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('designations-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('rtip')
            ->addTableClass('w-full text-sm text-left text-gray-500 dark:text-gray-400')
            ->orderBy(2);
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            Column::make('title')->title('Job Title')->orderable(false),
            Column::computed('department')->title('Department')->orderable(false),
            Column::computed('actions')->title('Actions')->exportable(false)->printable(false)->orderable(false),
        ];
    }

    protected function filename(): string
    {
        return 'Designations_'.date('YmdHis');
    }
}
