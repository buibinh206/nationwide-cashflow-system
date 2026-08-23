<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('role:Quản trị hệ thống')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard'); 
        })->name('dashboard');

        Route::resource('branches', \App\Http\Controllers\Admin\BranchController::class);
        Route::resource('branches.vaults', \App\Http\Controllers\Admin\VaultController::class)->except(['index', 'show']);
    });

    Route::get('/treasury', function () {
        return view('dashboard'); // Placeholder
    })->middleware('role:Giám đốc nguồn vốn')->name('treasury.dashboard');

    Route::get('/branch', function () {
        return view('dashboard'); // Placeholder
    })->middleware('role:Giám đốc chi nhánh')->name('branch.dashboard');

    Route::get('/teller', function () {
        return view('dashboard'); // Placeholder
    })->middleware('role:Giao dịch viên - Thủ quỹ')->name('teller.dashboard');

    Route::get('/auditor', function () {
        return view('dashboard'); // Placeholder
    })->middleware('role:Kiểm soát viên - Thanh tra')->name('auditor.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
