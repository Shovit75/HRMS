<?php

namespace App\DataTables;

use App\Models\Attendance;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AttendancesDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('employee', fn (Attendance $attendance) => e($attendance->user->name))
            ->editColumn('date', fn (Attendance $attendance) => $attendance->date->format('d-m-Y'))
            ->editColumn('check_in', fn (Attendance $attendance) => $attendance->check_in?->format('H:i:s') ?? '—')
            ->editColumn('check_out', fn (Attendance $attendance) => $attendance->check_out?->format('H:i:s') ?? '—')
            ->editColumn('status', fn (Attendance $attendance) => $this->statusBadge($attendance))
            ->addColumn('actions', fn (Attendance $attendance) => $this->statusForm($attendance))
            ->addColumn('edit', fn (Attendance $attendance) => $this->editLink($attendance))
            ->rawColumns(['status', 'actions', 'edit']);
    }

    public function query(Attendance $model)
    {
        $query = $model->newQuery()->with('user.roles')->orderByDesc('date')->orderByDesc('check_in');
        $toDateRules = ['nullable', 'date_format:Y-m-d H:i'];

        if (request()->filled('from_date')) {
            $toDateRules[] = 'after_or_equal:from_date';
        }

        $filters = request()->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'from_date' => ['nullable', 'date_format:Y-m-d H:i'],
            'to_date' => $toDateRules,
        ]);

        if (request()->filled('status') && in_array(request('status'), ['Present', 'Late', 'Half Day', 'Absent'], true)) {
            $query->where('status', request('status'));
        }

        if (! empty($filters['name'])) {
            $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$filters['name'].'%'));
        }

        if (! empty($filters['from_date'])) {
            $fromDate = substr($filters['from_date'], 0, 10);
            $query->where(function ($dateQuery) use ($filters, $fromDate) {
                $dateQuery
                    ->where('check_in', '>=', $filters['from_date'])
                    ->orWhere(fn ($nullCheckInQuery) => $nullCheckInQuery->whereNull('check_in')->whereDate('date', '>=', $fromDate));
            });
        }

        if (! empty($filters['to_date'])) {
            $toDate = substr($filters['to_date'], 0, 10);
            $query->where(function ($dateQuery) use ($filters, $toDate) {
                $dateQuery
                    ->where('check_in', '<=', $filters['to_date'])
                    ->orWhere(fn ($nullCheckInQuery) => $nullCheckInQuery->whereNull('check_in')->whereDate('date', '<=', $toDate));
            });
        }

        return $query;
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('attendances-table')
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
            Column::make('date')->title('Date')->orderable(false),
            Column::computed('employee')->title('Employee')->orderable(false),
            Column::make('check_in')->title('Check In')->orderable(false),
            Column::make('check_out')->title('Check Out')->orderable(false),
            Column::make('status')->title('Status')->orderable(false),
            Column::computed('actions')->title('Set Status')->exportable(false)->printable(false)->orderable(false),
            Column::computed('edit')->title('Edit')->exportable(false)->printable(false)->orderable(false),
        ];
    }

    private function statusForm(Attendance $attendance): string
    {
        if (! $this->canEdit($attendance)) {
            return '—';
        }

        $options = collect(['Present', 'Late', 'Half Day', 'Absent'])
            ->map(fn ($status) => '<option value="'.e($status).'"'.($attendance->status === $status ? ' selected' : '').'>'.e($status).'</option>')
            ->implode('');

        return '<form method="POST" action="'.route('attendances.update-status', $attendance).'" class="flex min-w-[190px] items-center gap-2">'
            .'<input type="hidden" name="_token" value="'.e(csrf_token()).'">'
            .'<input type="hidden" name="_method" value="PATCH">'
            .'<select name="status" aria-label="Status for '.e($attendance->user->name).' on '.$attendance->date->format('Y-m-d').'" class="min-w-0 rounded-md border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">'.$options.'</select>'
            .'<button type="submit" class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">Save</button>'
            .'</form>';
    }

    private function statusBadge(Attendance $attendance): string
    {
        $classes = match ($attendance->status) {
            'Present' => 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100',
            'Late' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100',
            'Half Day' => 'bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100',
            'Absent' => 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100',
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-medium '.$classes.'">'.e($attendance->status).'</span>';
    }

    private function editLink(Attendance $attendance): string
    {
        if (! $this->canEdit($attendance)) {
            return '—';
        }

        return '<a href="'.route('attendances.edit', $attendance).'" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">Edit</a>';
    }

    private function canEdit(Attendance $attendance): bool
    {
        return auth()->user()->hasRole('Admin') || ! $attendance->user->hasRole('Admin');
    }

    protected function filename(): string
    {
        return 'Attendances_'.date('YmdHis');
    }
}
