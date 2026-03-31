<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\EmployeeManagementController;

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

require __DIR__.'/auth.php';
