<?php

namespace App\DataTables;

use App\Models\LeaveApplication;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class LeaveApplicationsDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('employee', fn (LeaveApplication $application) => $application->user->name)
            ->addColumn('leave_type', fn (LeaveApplication $application) => $application->leaveType->name)
            ->addColumn('dates', fn (LeaveApplication $application) => $application->start_date->format('M j, Y h:i A').' – '.$application->end_date->format('M j, Y h:i A'))
            ->editColumn('status', function (LeaveApplication $application) {
                $classes = match ($application->status) {
                    'Approved' => 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100',
                    'Rejected' => 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100',
                    default => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100',
                };

                return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-medium '.$classes.'">'.e($application->status).'</span>';
            })
            ->addColumn('decision', function (LeaveApplication $application) {
                $details = array_filter([
                    $application->decision_note,
                    $application->reviewer
                        ? 'By '.$application->reviewer->name.($application->reviewed_at ? ' · '.$application->reviewed_at->format('M j, Y') : '')
                        : '—',
                ]);

                return implode(' · ', $details);
            })
            ->addColumn('review', fn (LeaveApplication $application) => $this->reviewForm($application))
            ->addColumn('edit', fn (LeaveApplication $application) => $this->editLink($application))
            ->filterColumn('employee', function ($query, $keyword) {
                $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$keyword.'%'));
            })
            ->filterColumn('leave_type', function ($query, $keyword) {
                $query->whereHas('leaveType', fn ($typeQuery) => $typeQuery->where('name', 'like', '%'.$keyword.'%'));
            })
            ->rawColumns(['status', 'review', 'edit']);
    }

    public function query(LeaveApplication $model)
    {
        $user = auth()->user();
        $canManageAllLeaves = $user->hasAnyRole(['Admin', 'HR']);
        $toDateRules = ['nullable', 'date_format:Y-m-d H:i'];

        if (request()->filled('from_date')) {
            $toDateRules[] = 'after_or_equal:from_date';
        }

        $filters = request()->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'from_date' => ['nullable', 'date_format:Y-m-d H:i'],
            'to_date' => $toDateRules,
        ]);

        return $model->newQuery()
            ->with(['leaveType', 'user', 'reviewer'])
            ->when(! $canManageAllLeaves, fn ($query) => $query->where('user_id', $user->id))
            ->when(
                ! empty($filters['name']),
                fn ($query) => $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$filters['name'].'%')),
            )
            ->when(! empty($filters['from_date']), fn ($query) => $query->where('end_date', '>=', $filters['from_date']))
            ->when(! empty($filters['to_date']), fn ($query) => $query->where('start_date', '<=', $filters['to_date']))
            ->latest();
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('leave-applications-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('rtip')
            ->addTableClass('w-full text-sm text-left text-gray-500 dark:text-gray-400')
            ->orderBy(1);
    }

    protected function getColumns()
    {
        $columns = [
            Column::make('DT_RowIndex')
                ->title('#')
                ->searchable(false)
                ->orderable(false),
        ];

        if (auth()->user()->hasAnyRole(['Admin', 'HR'])) {
            $columns[] = Column::computed('employee')
                ->title('Employee')
                ->orderable(false);
        }

        $columns = [
            ...$columns,
            Column::computed('leave_type')
                ->title('Leave type')
                ->orderable(false),
            Column::computed('dates')
                ->title('Dates')
                ->searchable(false)
                ->orderable(false),
            Column::make('status')
                ->title('Status')
                ->orderable(false),
        ];

        if (auth()->user()->hasAnyRole(['Admin', 'HR'])) {
            $columns[] = Column::computed('review')
                ->title('Review')
                ->exportable(false)
                ->printable(false)
                ->orderable(false);
        }

        $columns[] = Column::computed('decision')
            ->title('Decision')
            ->orderable(false);
        $columns[] = Column::computed('edit')
            ->title('Actions')
            ->exportable(false)
            ->printable(false)
            ->orderable(false);

        return $columns;
    }

    protected function filename(): string
    {
        return 'Leave_Applications_'.date('YmdHis');
    }

    private function editLink(LeaveApplication $application): string
    {
        $user = auth()->user();
        $canManageAllLeaves = $user->hasAnyRole(['Admin', 'HR']);
        $canEdit = $application->status === 'Pending'
            && ($canManageAllLeaves || $application->user_id === $user->id);

        if (! $canEdit) {
            return '—';
        }

        return '<a href="'.route('leaves.edit', $application).'" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">Edit</a>';
    }

    private function reviewForm(LeaveApplication $application): string
    {
        $user = auth()->user();
        $cannotReviewOwnApplication = $user->hasRole('HR')
            && ! $user->hasRole('Admin')
            && $application->user_id === $user->id;

        if (! $user->hasAnyRole(['Admin', 'HR']) || $application->status !== 'Pending' || $cannotReviewOwnApplication) {
            return '—';
        }

        $action = route('leaves.review', $application);
        $note = e($application->decision_note ?? '');

        return '<form method="POST" action="'.e($action).'" class="min-w-64 space-y-2">'
            .'<input type="hidden" name="_token" value="'.e(csrf_token()).'">'
            .'<textarea name="decision_note" rows="2" maxlength="5000" placeholder="Optional decision note" class="w-full rounded-md border border-gray-300 px-2 py-1 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">'.$note.'</textarea>'
            .'<div class="flex flex-wrap gap-2">'
            .'<button type="submit" name="status" value="Approved" class="rounded-md bg-green-600 px-3 py-1.5 text-sm text-white hover:bg-green-700">Approve</button>'
            .'<button type="submit" name="status" value="Rejected" class="rounded-md bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700">Reject</button>'
            .'</div>'
            .'</form>';
    }
}
