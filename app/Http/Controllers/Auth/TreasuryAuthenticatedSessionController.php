<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TreasuryAuthenticatedSessionController extends Controller
{
    /**
     * Display the treasury login view.
     */
    public function create(): View
    {
        return view('auth.treasury-login');
    }

    /**
     * Handle an incoming treasury authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Check if the user is a treasury director
        if (!$user->hasRole('Giám đốc nguồn vốn')) {
            // Not a treasury director, logout and throw error
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Truy cập bị từ chối: Phân quyền tài khoản không hợp lệ. Vui lòng sử dụng đúng cổng đăng nhập dành cho cấp độ của bạn.',
            ]);
        }

        // Is a treasury director, redirect to treasury dashboard
        return redirect()->intended(route('treasury.dashboard', absolute: false));
    }
}
