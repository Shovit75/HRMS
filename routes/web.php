<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\EmailLogController;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\MailtrapWebhookController;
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

});

require __DIR__.'/auth.php';
