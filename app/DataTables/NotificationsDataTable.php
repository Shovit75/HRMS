<?php

namespace App\DataTables;

use App\Models\Notification;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class NotificationsDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('user', function ($row) {
                return $row->user ? $row->user->name : 'N/A';
            })
            ->editColumn('type', function($row){
                return '<div class="max-w-xs truncate" title="' . htmlspecialchars($row->type) . '">' . $row->type . '</div>';
            })
            ->addColumn('is_read', function($row){
                if($row->isReadByCurrentUser()){
                    return '<span class="inline-flex items-center px-3 py-1">Read</span>';
                } else {
                    return '<span class="inline-flex items-center px-3 py-1">Unread</span>';
                }
            })
            ->editColumn('message', function($row){
                return '<div class="max-w-xs truncate" title="' . htmlspecialchars($row->message) . '">' . $row->message . '</div>';
            })
            ->editColumn('created_at', function($row){
                return $row->created_at->format('d-m-Y H:i');
            })
            ->addColumn('action', function($row){
                $viewBtn = '<a href="' . route('notifications.view', $row->id) . '" class="inline-flex items-center gap-1 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    View
                </a>';

                $readBtn = '';
                if(!$row->isReadByCurrentUser()){
                    $readBtn = '<a href="' . route('notifications.read', $row->id) . '" class="inline-flex items-center gap-1 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-md transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Read
                    </a>';
                }
                
                return '<div class="flex items-center space-x-2 gap-5">' . $readBtn. $viewBtn . '</div>';
            })
            ->rawColumns(['action', 'type', 'is_read', 'message']);
    }

    public function query(Notification $model)
    {
        $request = request();

        $model = $model->select('*')
            ->with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->newQuery();

        // If not admin, only show their own notifications
        if(!auth()->user()->hasRole('Admin')){
            $model = $model->where('user_id', auth()->id());
        }

        // Filter by type
        if(isset($request->type) && $request->type){
            $model->where('type', $request->type);
        }

        // Filter by user
        if(isset($request->user_id) && $request->user_id){
            $model->where('user_id', $request->user_id);
        }

        if(isset($request->is_read) && $request->is_read !== ''){
            if($request->is_read == '1'){
                $model->whereRaw('JSON_CONTAINS(COALESCE(read_by, "[]"), ?)', [json_encode(auth()->id())]);
            } else {
                $model->whereRaw('NOT JSON_CONTAINS(COALESCE(read_by, "[]"), ?)', [json_encode(auth()->id())]);
            }
        }

        // Search in user name, title and message
        if(isset($request->search) && $request->search && is_string($request->search)){
            $model->where(function($q) use ($request) {
                $q->where('title', 'LIKE', '%' . $request->search . '%')
                ->orWhere('message', 'LIKE', '%' . $request->search . '%')
                ->orWhereHas('user', function($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%');
                });
            });
        }

        return $model;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('notifications-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('rtip')
            ->addTableClass('w-full text-sm text-left text-gray-500 dark:text-gray-400')
            ->orderBy(6)
            ->parameters([
                'drawCallback' => 'function() { console.log("Notifications table drawn"); }',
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
            Column::computed('user')
                ->title('User')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('type')
                ->title('Type')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('title')
                ->title('Title')
                ->orderable(false)
                ->addClass('px-6 py-4 font-medium'),
            Column::make('message')
                ->title('Message')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::computed('is_read')
                ->title('Status')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('created_at')
                ->title('Created At')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::computed('action')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->width(200)
                ->addClass('px-6 py-4 text-center')
        ];
    }

    protected function filename(): string
    {
        return 'Notifications_' . date('YmdHis');
    }
}
