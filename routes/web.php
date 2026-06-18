<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AuditController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['web'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\DashboardController::class, 'index']);
    
    Route::get('/admin/accounts', [AccountController::class, 'index']);
    Route::post('/admin/accounts/{accountNumber}/status', [AccountController::class, 'updateStatus'])->name('admin.accounts.update-status');
    Route::get('/admin/transactions', [TransactionController::class, 'index']);
    Route::get('/admin/branches', [BranchController::class, 'index']);
    
    // Super Admin Only
    Route::get('/admin/audit-logs', [AuditController::class, 'index']);
    Route::get('/admin/branch-admins', [AuditController::class, 'admins']);
    Route::get('/admin/register-admin', [AdminController::class, 'showRegister']);
    Route::post('/admin/register-admin', [AdminController::class, 'register']);
    Route::get('/admin/branches/create', [BranchController::class, 'create']);
    Route::post('/admin/branches', [BranchController::class, 'store']);
});

Route::get('/', function () {
    return redirect('/login');
});
