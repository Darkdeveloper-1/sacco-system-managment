<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanRepaymentController;
use App\Http\Controllers\MemberAuthController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.role-select');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');

    // Unified Add New page
    Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');

    // Members
    Route::resource('members', MemberController::class);

    // Savings
    Route::resource('savings', SavingController::class)->except(['edit', 'update', 'show']);

    // Loans
    Route::resource('loans', LoanController::class)->except(['edit', 'update']);

    // Loan Repayments
    Route::get('loans/{loan}/repayments/create', [LoanRepaymentController::class, 'create'])->name('repayments.create');
    Route::post('loans/{loan}/repayments', [LoanRepaymentController::class, 'store'])->name('repayments.store');
    Route::delete('loans/{loan}/repayments/{repayment}', [LoanRepaymentController::class, 'destroy'])->name('repayments.destroy');

    // Reports
    Route::get('/reports/member-statement/{member}', [ReportController::class, 'memberStatement'])
        ->name('reports.member-statement');
});

// Member (public) routes
Route::prefix('member')->name('member.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [MemberAuthController::class, 'createLogin'])->name('login');
        Route::post('login', [MemberAuthController::class, 'storeLogin'])->name('login.store');
        Route::get('register', [MemberAuthController::class, 'createRegister'])->name('register');
        Route::post('register', [MemberAuthController::class, 'storeRegister'])->name('register.store');
    });

    Route::middleware('auth:member')->group(function () {
        Route::get('dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [MemberAuthController::class, 'logout'])->name('logout');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
