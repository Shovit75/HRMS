<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\EmailLogController;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\MailtrapWebhookController;
use App\Http\Controllers\PayrollPayslipController;
use App\Http\Controllers\PayrollPolicyController;
use App\Http\Controllers\PayrollProfileController;
use App\Http\Controllers\PayrollRunController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/webhooks/mailtrap', [MailtrapWebhookController::class, 'handle'])
    ->withoutMiddleware([VerifyCsrfToken::class]);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Users Controller
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/update/{id}', [UserController::class, 'update'])->name('users.update');
    Route::get('/users/delete/{id}', [UserController::class, 'delete'])->name('users.delete');

    // Roles Controller
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');

    Route::resource('departments', DepartmentController::class)->except(['show']);
    Route::resource('designations', DesignationController::class)->except(['show']);

    // Email Logs Controller
    Route::get('/email-logs', [EmailLogController::class, 'index'])->name('email-logs.index');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');

    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
    Route::get('/attendances/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit');
    Route::put('/attendances/{attendance}', [AttendanceController::class, 'update'])->name('attendances.update');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
    Route::post('/attendances/check-in', [AttendanceController::class, 'checkIn'])->name('attendances.check-in');
    Route::post('/attendances/check-out', [AttendanceController::class, 'checkOut'])->name('attendances.check-out');
    Route::patch('/attendances/{attendance}/status', [AttendanceController::class, 'updateStatus'])->name('attendances.update-status');

    Route::resource('leave-types', LeaveTypeController::class)->except(['show']);

    Route::get('/leaves', [LeaveApplicationController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [LeaveApplicationController::class, 'create'])->name('leaves.create');
    Route::get('/leaves/{leaveApplication}/edit', [LeaveApplicationController::class, 'edit'])->name('leaves.edit');
    Route::put('/leaves/{leaveApplication}', [LeaveApplicationController::class, 'update'])->name('leaves.update');
    Route::post('/leaves', [LeaveApplicationController::class, 'store'])->name('leaves.store');
    Route::post('/leaves/{leaveApplication}/review', [LeaveApplicationController::class, 'review'])->name('leaves.review');

    Route::get('/payroll/my-payslips', [PayrollPayslipController::class, 'index'])->name('payroll.payslips.index');
    Route::get('/payroll/payslips/{item}', [PayrollPayslipController::class, 'show'])->name('payroll.payslips.show');

    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/profiles', [PayrollProfileController::class, 'index'])->name('profiles.index');
        Route::get('/profiles/create', [PayrollProfileController::class, 'create'])->name('profiles.create');
        Route::post('/profiles', [PayrollProfileController::class, 'store'])->name('profiles.store');
        Route::get('/profiles/{profile}/edit', [PayrollProfileController::class, 'edit'])->name('profiles.edit');
        Route::put('/profiles/{profile}', [PayrollProfileController::class, 'update'])->name('profiles.update');

        Route::get('/policies', [PayrollPolicyController::class, 'index'])->name('policies.index');
        Route::get('/policies/create', [PayrollPolicyController::class, 'create'])->name('policies.create');
        Route::post('/policies', [PayrollPolicyController::class, 'store'])->name('policies.store');
        Route::get('/policies/{policy}/edit', [PayrollPolicyController::class, 'edit'])->name('policies.edit');
        Route::put('/policies/{policy}', [PayrollPolicyController::class, 'update'])->name('policies.update');

        Route::get('/runs', [PayrollRunController::class, 'index'])->name('runs.index');
        Route::get('/runs/create', [PayrollRunController::class, 'create'])->name('runs.create');
        Route::post('/runs', [PayrollRunController::class, 'store'])->name('runs.store');
        Route::get('/runs/{run}', [PayrollRunController::class, 'show'])->name('runs.show');
        Route::post('/runs/{run}/finalize', [PayrollRunController::class, 'finalize'])->name('runs.finalize');
        Route::get('/runs/{run}/export', [PayrollRunController::class, 'export'])->name('runs.export');
        Route::put('/items/{item}', [PayrollRunController::class, 'updateItem'])->name('items.update');
    })->middleware('role:Admin|HR');

});

require __DIR__.'/auth.php';
