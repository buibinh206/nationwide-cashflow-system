<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TellerAuthenticatedSessionController extends Controller
{
    /**
     * Display the teller login view.
     */
    public function create(): View
    {
        return view('auth.teller-login');
    }

    /**
     * Handle an incoming teller authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Check if the user is a Teller
        if (!$user->hasRole('Giao dịch viên - Thủ quỹ')) {
            // Not a teller, logout and throw error
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Tài khoản của bạn không có quyền truy cập cổng Giao dịch viên - Thủ quỹ. Vui lòng quay lại Cổng Nhân viên.',
            ]);
        }

        // Is a teller, redirect to teller dashboard
        return redirect()->intended(route('teller.dashboard', absolute: false));
    }
}
