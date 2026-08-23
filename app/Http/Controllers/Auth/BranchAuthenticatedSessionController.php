<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BranchAuthenticatedSessionController extends Controller
{
    /**
     * Display the branch login view.
     */
    public function create(): View
    {
        return view('auth.branch-login');
    }

    /**
     * Handle an incoming branch authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Check if the user is a branch director
        if (!$user->hasRole('Giám đốc chi nhánh')) {
            // Not a branch director, logout and throw error
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Truy cập bị từ chối: Phân quyền tài khoản không hợp lệ. Vui lòng sử dụng đúng cổng đăng nhập dành cho cấp độ của bạn.',
            ]);
        }

        // Is a branch director, redirect to branch dashboard
        return redirect()->intended(route('branch.dashboard', absolute: false));
    }
}
