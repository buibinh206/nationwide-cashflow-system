<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function (Illuminate\Http\Request $request) {
        $user = $request->user();
        if ($user->hasRole('Quản trị hệ thống')) return redirect()->route('admin.dashboard');
        if ($user->hasRole('Giám đốc nguồn vốn')) return redirect()->route('treasury.dashboard');
        if ($user->hasRole('Giám đốc chi nhánh')) return redirect()->route('branch.dashboard');
        if ($user->hasRole('Giao dịch viên - Thủ quỹ')) return redirect()->route('teller.dashboard');
        if ($user->hasRole('Kiểm soát viên - Thanh tra')) return redirect()->route('auditor.dashboard');
        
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
