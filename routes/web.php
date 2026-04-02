<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\EmployeeManagementController;
use App\Http\Controllers\AttendanceController;

use App\Http\Controllers\LeaveController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkIn');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkOut');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile/employee', [EmployeeProfileController::class, 'edit'])->name('profile.employee.edit');
    Route::patch('/profile/employee', [EmployeeProfileController::class, 'update'])->name('profile.employee.update');

    // Liste des employés
    Route::get('/admin/employees', [EmployeeManagementController::class, 'index'])->name('admin.employees.index');

    // Changement de rôle (PATCH)
    Route::patch('/admin/users/{user}/role', [EmployeeManagementController::class, 'updateRole'])->name('admin.users.update-role');

    // Suppression SoftDelete (DELETE)
    Route::delete('/admin/employees/{employee}', [EmployeeManagementController::class, 'destroy'])->name('admin.employees.destroy');
});

Route::middleware(['auth', 'can:admin-hr-access'])->group(function () {
    Route::get('/admin/attendances', [AttendanceController::class, 'index'])->name('admin.attendances.index');

    // Affichage de la liste
    Route::get('/admin/leaves', [LeaveController::class, 'index'])->name('admin.leaves.index');
    // Action d'approbation ou refus
    Route::patch('/admin/leaves/{leave}/status', [LeaveController::class, 'updateStatus'])->name('admin.leaves.updateStatus');
});

Route::get('/admin/employees/{employee}/edit', [EmployeeManagementController::class, 'edit'])->name('employees.edit');
Route::put('/admin/employees/{employee}', [EmployeeManagementController::class, 'update'])->name('employees.update');

Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store')->middleware('auth');

require __DIR__ . '/auth.php';
