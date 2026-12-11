<?php

namespace App\Http\Controllers;

use App\DataTables\PayrollItemsDataTable;
use App\DataTables\PayrollRunsDataTable;
use App\Models\EmployeePayrollProfile;
use App\Models\PayrollItem;
use App\Models\PayrollPolicy;
use App\Models\PayrollRun;
use App\Services\PayrollCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayrollRunController extends Controller
{
    public function index(PayrollRunsDataTable $dataTable)
    {
        $this->ensurePayrollManager();

        return $dataTable->render('backend.payroll.runs.index');
    }

    public function create()
    {
        $this->ensurePayrollManager();

        return view('backend.payroll.runs.create');
    }

    public function store(Request $request, PayrollCalculator $calculator)
    {
        $this->ensurePayrollManager();

        $data = $request->validate([
            'year' => ['required', 'integer', 'between:2000,2100'],
            'month' => ['required', 'integer', 'between:1,12'],
        ]);

        if (PayrollRun::query()->where($data)->exists()) {
            throw ValidationException::withMessages([
                'month' => 'A payroll run already exists for this month.',
            ]);
        }

        $periodStart = Carbon::create($data['year'], $data['month'], 1)->startOfDay();
        $periodEnd = $periodStart->copy()->endOfMonth();
        $daysInMonth = $periodStart->daysInMonth;

        $profiles = EmployeePayrollProfile::query()
            ->with(['user', 'user.roles'])
            ->whereDate('effective_from', '<=', $periodEnd)
            ->whereHas('user', fn ($query) => $query
                ->where(fn ($users) => $users->whereNull('status')->orWhere('status', 'Active'))
                ->whereDoesntHave('roles', fn ($roles) => $roles->where('name', 'Admin')))
            ->orderBy('user_id')
            ->get();

        if ($profiles->isEmpty()) {
            throw ValidationException::withMessages([
                'payroll' => 'No active employee or HR payroll profiles are effective for this month.',
            ]);
        }

        $payrollData = [];

        foreach ($profiles as $profile) {
            $policy = PayrollPolicy::query()
                ->with('professionalTaxSlabs')
                ->where('state', $profile->work_state)
                ->whereDate('effective_from', '<=', $periodStart)
                ->where(fn ($query) => $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', $periodEnd))
                ->first();

            if (! $policy) {
                throw ValidationException::withMessages([
                    'payroll' => "No complete policy for {$profile->work_state} covers {$periodStart->format('F Y')} (employee: {$profile->user->name}).",
                ]);
            }

            $salaryComponents = $calculator->snapshot($profile);
            $effectiveDate = $profile->effective_from->greaterThan($periodStart)
                ? $profile->effective_from
                : $periodStart;
            $initialLopDays = (float) $periodStart->diffInDays($effectiveDate);
            $calculation = $calculator->calculate(
                $salaryComponents,
                $calculator->policySnapshot($policy),
                (int) $data['month'],
                $daysInMonth,
                $initialLopDays,
            );

            $payrollData[] = [
                'profile' => $profile,
                'salary_components' => $salaryComponents,
                'policy_snapshot' => $calculator->policySnapshot($policy),
                'lop_days' => $initialLopDays,
                'calculation' => $calculation,
            ];
        }

        $run = DB::transaction(function () use ($data, $payrollData, $daysInMonth) {
            $run = PayrollRun::create([
                ...$data,
                'status' => 'Draft',
                'created_by' => auth()->id(),
            ]);

            foreach ($payrollData as $entry) {
                $run->items()->create([
                    'user_id' => $entry['profile']->user_id,
                    'profile_id' => $entry['profile']->id,
                    'salary_components' => $entry['salary_components'],
                    'policy_snapshot' => $entry['policy_snapshot'],
                    'earning_lines' => $entry['calculation']['earning_lines'],
                    'deduction_lines' => $entry['calculation']['deduction_lines'],
                    'employer_contribution_lines' => $entry['calculation']['employer_contribution_lines'],
                    'days_in_month' => $daysInMonth,
                    'lop_days' => $entry['lop_days'],
                    'gross_salary' => $entry['calculation']['gross_salary'],
                    'total_deductions' => $entry['calculation']['total_deductions'],
                    'net_salary' => $entry['calculation']['net_salary'],
                    'employer_cost' => $entry['calculation']['employer_cost'],
                ]);
            }

            return $run;
        });

        return redirect()->route('payroll.runs.show', $run)->with('success', 'Draft payroll run created.');
    }

    public function show(PayrollRun $run, PayrollItemsDataTable $dataTable)
    {
        $this->ensurePayrollManager();

        $totals = $run->items()
            ->selectRaw('COALESCE(SUM(gross_salary), 0) as gross_total')
            ->selectRaw('COALESCE(SUM(total_deductions), 0) as deductions_total')
            ->selectRaw('COALESCE(SUM(net_salary), 0) as net_total')
            ->selectRaw('COALESCE(SUM(employer_cost), 0) as employer_cost_total')
            ->first();

        return $dataTable->forRun($run)->render('backend.payroll.runs.show', [
            'run' => $run,
            'totals' => $totals,
        ]);
    }

    public function updateItem(Request $request, PayrollItem $item, PayrollCalculator $calculator)
    {
        $this->ensurePayrollManager();

        $data = $request->validate([
            'lop_days' => ['required', 'numeric', 'min:0', 'max:'.$item->days_in_month],
            'tds_amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        DB::transaction(function () use ($item, $calculator, $data) {
            $run = PayrollRun::query()->lockForUpdate()->findOrFail($item->payroll_run_id);
            abort_if($run->status !== 'Draft', 403, 'Finalized payroll runs cannot be changed.');

            $calculation = $calculator->calculate(
                $item->salary_components,
                $item->policy_snapshot,
                $run->month,
                $item->days_in_month,
                (float) $data['lop_days'],
                (float) $data['tds_amount'],
            );

            $item->update([
                'lop_days' => $data['lop_days'],
                'earning_lines' => $calculation['earning_lines'],
                'deduction_lines' => $calculation['deduction_lines'],
                'employer_contribution_lines' => $calculation['employer_contribution_lines'],
                'gross_salary' => $calculation['gross_salary'],
                'total_deductions' => $calculation['total_deductions'],
                'net_salary' => $calculation['net_salary'],
                'employer_cost' => $calculation['employer_cost'],
            ]);
        });

        return redirect()->route('payroll.runs.show', $item->payroll_run_id)->with('success', 'Payroll item updated.');
    }

    public function finalize(PayrollRun $run)
    {
        $this->ensurePayrollManager();

        DB::transaction(function () use ($run) {
            $lockedRun = PayrollRun::query()->lockForUpdate()->findOrFail($run->id);
            abort_if($lockedRun->status !== 'Draft', 403, 'This payroll run has already been finalized.');
            abort_if(! $lockedRun->items()->exists(), 422, 'An empty payroll run cannot be finalized.');

            $lockedRun->update([
                'status' => 'Finalized',
                'finalized_by' => auth()->id(),
                'finalized_at' => now(),
            ]);
        });

        return redirect()->route('payroll.runs.show', $run)->with('success', 'Payroll run finalized and locked.');
    }

    public function export(PayrollRun $run)
    {
        $this->ensurePayrollManager();
        abort_unless($run->status === 'Finalized', 403, 'Only finalized payroll runs can be exported.');

        return response()->streamDownload(function () use ($run) {
            $output = fopen('php://output', 'w');
            fputcsv($output, [
                'Employee',
                'Work state',
                'Basic salary',
                'Dearness allowance',
                'House rent allowance',
                'Special allowance',
                'Other earnings',
                'Gross salary',
                'LOP days',
                'Employee PF',
                'Employee ESI',
                'Professional Tax',
                'Employee LWF',
                'TDS',
                'Other deductions',
                'Total deductions',
                'Net salary',
                'Employer PF',
                'Employer ESI',
                'Employer LWF',
                'Employer cost',
            ]);

            $run->items()->with('user')->orderBy('user_id')->chunk(500, function ($items) use ($output) {
                foreach ($items as $item) {
                    $earnings = $item->earning_lines;
                    $deductions = $item->deduction_lines;
                    $employerContributions = $item->employer_contribution_lines;
                    fputcsv($output, [
                        $this->spreadsheetSafe($item->user->name),
                        $item->policy_snapshot['state'],
                        $earnings['Basic salary'] ?? 0,
                        $earnings['Dearness allowance'] ?? 0,
                        $earnings['House rent allowance'] ?? 0,
                        $earnings['Special allowance'] ?? 0,
                        $earnings['Other earnings'] ?? 0,
                        $item->gross_salary,
                        $item->lop_days,
                        $deductions['Employee PF'] ?? 0,
                        $deductions['Employee ESI'] ?? 0,
                        $deductions['Professional Tax'] ?? 0,
                        $deductions['Employee LWF'] ?? 0,
                        $deductions['TDS'] ?? 0,
                        $deductions['Other deductions'] ?? 0,
                        $item->total_deductions,
                        $item->net_salary,
                        $employerContributions['Employer PF'] ?? 0,
                        $employerContributions['Employer ESI'] ?? 0,
                        $employerContributions['Employer LWF'] ?? 0,
                        $item->employer_cost,
                    ]);
                }
            });

            fclose($output);
        }, 'salary-register-'.$run->year.'-'.str_pad((string) $run->month, 2, '0', STR_PAD_LEFT).'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function spreadsheetSafe(string $value): string
    {
        return preg_match('/^[\s]*[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }

    private function ensurePayrollManager(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['Admin', 'HR']), 403);
    }
}
