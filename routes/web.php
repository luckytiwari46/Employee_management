<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return redirect()->route('employee.create');
});
Route::get('/register', [EmpController::class, 'create'])->name('employee.create');
Route::post('/register-submit', [EmpController::class, 'store'])->name('employee.store');

Route::get('/employees', [EmpController::class, 'index'])->name('employee.index');


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth.session')->group(function() {
    Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])->name('user.dashboard');
    Route::post('/user/add-qualification', [DashboardController::class, 'addQualification'])->name('user.addQualification');
    Route::post('/user/add-experience', [DashboardController::class, 'addExperience'])->name('user.addExperience');


    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/employee/{id}', [DashboardController::class, 'showEmployee'])->name('admin.employee.show');
});
