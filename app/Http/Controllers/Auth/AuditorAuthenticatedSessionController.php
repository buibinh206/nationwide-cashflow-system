<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuditorAuthenticatedSessionController extends Controller
{
    /**
     * Display the auditor login view.
     */
    public function create(): View
    {
        return view('auth.auditor-login');
    }

    /**
     * Handle an incoming auditor authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Check if the user is an Auditor
        if (!$user->hasRole('Kiểm soát viên - Thanh tra')) {
            // Not an auditor, logout and throw error
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Tài khoản của bạn không có quyền truy cập cổng Kiểm soát viên - Thanh tra. Vui lòng quay lại Cổng Nhân viên.',
            ]);
        }

        // Is an auditor, redirect to auditor dashboard
        return redirect()->intended(route('auditor.dashboard', absolute: false));
    }
}
