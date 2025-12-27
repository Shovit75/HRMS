<?php

namespace App\DataTables;

use App\Models\EmailLog;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use \Carbon\Carbon;

class EmailLogDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->editColumn('recipent_email', function($row){
                return $row->recipent_email ?? 'N/A';
            })
            ->editColumn('sending_domain', function($row){
                return $row->sending_domain ?? 'N/A';
            })
            ->editColumn('event_timestamp', function($row){
                return $row->event_timestamp ? Carbon::parse($row->event_timestamp)->format('d/m/Y h:i A') : 'N/A';
            })
            ->editColumn('created_at', function($row){
                return $row->created_at->format('d-m-Y');
            })
            ->editColumn('updated_at', function($row){
                return $row->updated_at->format('d-m-Y');
            })
            ->editColumn('status', function($row){
                if($row->status == 'delivery'){
                    return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">' . $row->status . '</span>';
                } else {
                    return '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100">' . $row->status . '</span>';
                }
            })
            ->rawColumns(['status']);
    }

    public function query(EmailLog $model)
    {
        $request = request();

        $model = $model->select('id','message_id','subject','recipent_email','sending_domain','status','event_timestamp','created_at','updated_at')
            ->orderBy('created_at', 'desc')
            ->newQuery();

        if(isset($request->message_id)){
            $model->where('message_id', 'LIKE', '%' . $request->message_id . '%');
        }

        if(isset($request->subject)){
            $model->where('subject', 'LIKE', '%' . $request->subject . '%');
        }

        if(isset($request->recipent_email)){
            $model->where('recipent_email', 'LIKE', '%' . $request->recipent_email . '%');
        }

        if(isset($request->sending_domain)){
            $model->where('sending_domain', 'LIKE', '%' . $request->sending_domain . '%');
        }

        if(isset($request->status)){
            $model->where('status', $request->status);
        }

        if(isset($request->from_date) && !empty($request->from_date)){
            $model->whereDate('created_at', '>=', $request->from_date);
        }

        if(isset($request->to_date) && !empty($request->to_date)){
            $model->whereDate('created_at', '<=', $request->to_date);
        }

        return $model;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('email-logs-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('rtip')
            ->addTableClass('w-full text-sm text-left text-gray-500 dark:text-gray-400')
            ->orderBy(7)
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
            Column::make('message_id')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('subject')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('recipent_email')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('sending_domain')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('status')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('event_timestamp')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('created_at')
                ->orderable(false)
                ->addClass('px-6 py-4'),
            Column::make('updated_at')
                ->orderable(false)
                ->addClass('px-6 py-4'),
        ];
    }

    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}
