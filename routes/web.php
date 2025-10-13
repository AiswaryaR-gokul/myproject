<?php

use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\RoleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('profile', [ProfileController::class, 'show'])->name('admin.profile.show');
    Route::post('profile/update-picture', [ProfileController::class, 'updatePicture'])->name('profile.update-picture');
    Route::get('profile/download-pdf', [ProfileController::class, 'downloadPdf'])->name('profile.download-pdf');

    // Company routes
    Route::get('settings/company', [CompanyController::class, 'show'])->name('company.show');
    Route::get('settings/company/edit', [CompanyController::class, 'edit'])->name('company.edit');
    Route::post('settings/company/edit', [CompanyController::class, 'update'])->name('company.update');

    // Employee routes
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    
    Route::get('/employees/datatable', [EmployeeController::class, 'datatable'])->name('employees.datatable');

    // ADD THIS IMPORT ROUTE - FIX FOR THE ERROR
    Route::post('/employees/import', [EmployeeController::class, 'import'])->name('employees.import');
    // Add this with your other employee routes
Route::get('/employees/{employee}/download', [EmployeeController::class, 'downloadPdf'])->name('employees.download-pdf');

    // Role routes
    // Role routes
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
Route::get('/roles/{role}', [RoleController::class, 'show'])->name('roles.show');
Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
Route::get('/roles/{role}/details', [RoleController::class, 'details'])->name('roles.details');

    // Change Password
    Route::get('change-password', [ProfileController::class, 'showChangePasswordForm'])
        ->name('profile.change-password');
    Route::post('change-password', [ProfileController::class, 'updatePassword'])
        ->name('profile.update-password');
});

require __DIR__.'/auth.php';