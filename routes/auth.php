<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('admin/login', [App\Http\Controllers\Auth\AdminAuthenticatedSessionController::class, 'create'])
        ->name('admin.login');

    Route::post('admin/login', [App\Http\Controllers\Auth\AdminAuthenticatedSessionController::class, 'store']);

    Route::get('treasury/login', [App\Http\Controllers\Auth\TreasuryAuthenticatedSessionController::class, 'create'])
        ->name('treasury.login');

    Route::post('treasury/login', [App\Http\Controllers\Auth\TreasuryAuthenticatedSessionController::class, 'store']);

    Route::get('branch/login', [App\Http\Controllers\Auth\BranchAuthenticatedSessionController::class, 'create'])
        ->name('branch.login');

    Route::post('branch/login', [App\Http\Controllers\Auth\BranchAuthenticatedSessionController::class, 'store']);

    Route::get('teller/login', [App\Http\Controllers\Auth\TellerAuthenticatedSessionController::class, 'create'])
        ->name('teller.login');

    Route::post('teller/login', [App\Http\Controllers\Auth\TellerAuthenticatedSessionController::class, 'store']);

    Route::get('auditor/login', [App\Http\Controllers\Auth\AuditorAuthenticatedSessionController::class, 'create'])
        ->name('auditor.login');

    Route::post('auditor/login', [App\Http\Controllers\Auth\AuditorAuthenticatedSessionController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
