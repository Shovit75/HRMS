<?php

namespace App\DataTables;

use App\Models\PayrollPolicy;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PayrollPoliciesDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->editColumn('effective_from', fn (PayrollPolicy $policy) => $policy->effective_from->format('d M Y'))
            ->editColumn('effective_to', fn (PayrollPolicy $policy) => $policy->effective_to?->format('d M Y') ?? 'Ongoing')
            ->addColumn('pf_rates', fn (PayrollPolicy $policy) => $policy->pf_employee_rate.'% / '.$policy->pf_employer_rate.'%')
            ->addColumn('esi_rates', fn (PayrollPolicy $policy) => $policy->esi_employee_rate.'% / '.$policy->esi_employer_rate.'%')
            ->addColumn('pt_slabs', fn (PayrollPolicy $policy) => $policy->professional_tax_slabs_count)
            ->addColumn('actions', fn (PayrollPolicy $policy) => '<a href="'.route('payroll.policies.edit', $policy).'" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">Edit</a>')
            ->rawColumns(['actions']);
    }

    public function query(PayrollPolicy $model)
    {
        return $model->newQuery()
            ->withCount('professionalTaxSlabs')
            ->orderBy('state')
            ->orderByDesc('effective_from');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('payroll-policies-table')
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
            Column::make('state')->title('State')->orderable(false),
            Column::computed('pf_rates')->title('PF employee / employer')->orderable(false),
            Column::computed('esi_rates')->title('ESI employee / employer')->orderable(false),
            Column::computed('pt_slabs')->title('PT slabs')->orderable(false),
            Column::make('effective_from')->title('Effective from')->orderable(false),
            Column::make('effective_to')->title('Effective to')->orderable(false),
            Column::computed('actions')->title('Actions')->exportable(false)->printable(false)->orderable(false),
        ];
    }

    protected function filename(): string
    {
        return 'Payroll_Policies_'.date('YmdHis');
    }
}
