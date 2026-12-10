<?php

namespace App\DataTables;

use Spatie\Permission\Models\Role;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class RolesDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn();
    }

    public function query(Role $model)
    {
        return $model->newQuery()
            ->where('guard_name', 'web')
            ->withCount('users')
            ->orderBy('name');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('roles-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('rtip')
            ->addTableClass('w-full text-sm text-left text-gray-500 dark:text-gray-400')
            ->orderBy(1);
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->title('#')
                ->searchable(false)
                ->orderable(false),
            Column::make('name')
                ->title('Role Name')
                ->addClass('px-4 py-3 font-medium text-gray-900 dark:text-white'),
            Column::make('users_count')
                ->title('Users Count')
                ->searchable(false)
                ->addClass('px-4 py-3'),
        ];
    }

    protected function filename(): string
    {
        return 'Roles_'.date('YmdHis');
    }
}
