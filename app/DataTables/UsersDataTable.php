<?php

namespace App\DataTables;

use App\Models\User;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UsersDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('role', function ($row) {
                $roles = $row->getRoleNames()->map(function ($role){
                    return str_replace('-', ' ', ucwords($role));
                })->toArray();
                return implode(' | ', $roles);
            })
            ->addColumn('department', function (User $row) {
                return $row->department?->name ?? '—';
            })
            ->addColumn('designation', function (User $row) {
                return $row->designation?->title ?? '—';
            })
            ->editColumn('created_at', function($row){
                return $row->created_at->format('d-m-Y');
            })
            ->editColumn('action', function($row){
                $editBtn = '<a href="' . route('users.edit', $row->id) . '" class="inline-flex items-center gap-1 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>';
                
                $deleteBtn = '<a href="' . route('users.delete', $row->id) . '" class="inline-flex items-center gap-2 px-3 py-2 ml-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-md transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Delete
                </a>';
                
                return '<div class="flex items-center space-x-2 gap-3">' . $editBtn . $deleteBtn . '</div>';
            })
            ->editColumn('status', function($row){
                if($row->status == 'Active'){
                    return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">' . $row->status . '</span>';
                } else {
                    return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100">' . $row->status . '</span>';
                }
            })
            ->rawColumns(['action', 'status']);
    }

    public function query(User $model)
    {
        $request = request();

        $model = $model->newQuery()
            ->with(['roles', 'department', 'designation'])
            ->orderBy('created_at', 'desc');

        if (! auth()->user()->hasAnyRole(['Admin', 'HR'])) {
            $model->whereDoesntHave('roles', function ($query) {
                $query->whereIn('name', ['Admin', 'HR']);
            });
        }

        if(isset($request->name)){
            $model->where('name', 'LIKE', '%' . $request->name . '%');
        }

        if(isset($request->status)){
            $model->where('status', $request->status);
        }

        if($request->has('role') && $request->role){
            $model->whereHas('roles', function($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        if ($request->filled('department_id')) {
            $model->where('department_id', $request->integer('department_id'));
        }

        if ($request->filled('designation_id')) {
            $model->where('designation_id', $request->integer('designation_id'));
        }

        return $model;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('users-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('rtip')
            ->addTableClass('w-full text-sm text-left text-gray-500 dark:text-gray-400')
            ->orderBy(8)
            ->parameters([
                'drawCallback' => 'function() { console.log("Table drawn"); }',
            ]);
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->title('#')
                ->searchable(false)
                ->orderable(false)
                ->addClass('px-6 py-4 font-medium text-gray-900 dark:text-white'),
            Column::make('name')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('email')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('phone')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::computed('role')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::computed('department')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::computed('designation')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('status')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('created_at')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(200)
                ->addClass('px-6 py-4 text-center')
        ];
    }

    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}