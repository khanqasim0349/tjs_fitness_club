<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberPaymentController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [MemberController::class, 'index'])->name('members.index');
Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
Route::post('/members', [MemberController::class, 'store'])->name('members.store');
Route::get('/members', [MemberController::class, 'getAll'])->name('members.getAll');
Route::get('/payments', [MemberPaymentController::class, 'index'])->name('payments.index');
Route::put('/payments/{id}/mark-paid', [MemberPaymentController::class, 'markAsPaid'])->name('payments.markAsPaid');
Route::post('/payments/generate-monthly', [MemberPaymentController::class, 'generateMonthlyPayments'])->name('payments.generateMonthly');
Route::get('/dashboard/analytics', [DashboardController::class, 'analytics'])->name('dashboard.analytics');
Route::get('/dashboard/analytics', [DashboardController::class, 'showAnalyticsPage'])->name('dashboard.analytics');

Route::get('/expenses', [ExpenseController::class, 'showList'])->name('expenses.index');
Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
Route::post('/expenses/store', [ExpenseController::class, 'storeBlade'])->name('expenses.store');
Route::get('members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
Route::put('members/{member}', [MemberController::class, 'update'])->name('members.update');
Route::delete('members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
// Edit
Route::get('expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
Route::put('expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');

// Delete
Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
