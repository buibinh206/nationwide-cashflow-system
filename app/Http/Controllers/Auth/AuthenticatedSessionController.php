<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Block admins from employee portal
        if ($user->hasRole('Quản trị hệ thống')) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Bạn là Quản trị viên. Vui lòng truy cập Cổng Quản trị (/admin/login) để đăng nhập.',
            ]);
        }

        // Block treasury directors from employee portal
        if ($user->hasRole('Giám đốc nguồn vốn')) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Bạn thuộc Ban Giám Đốc. Vui lòng truy cập Cổng Giám đốc nguồn vốn (/treasury/login) để đăng nhập.',
            ]);
        }

        // Block branch directors from employee portal
        if ($user->hasRole('Giám đốc chi nhánh')) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Bạn là Giám đốc chi nhánh. Vui lòng truy cập Cổng Giám đốc chi nhánh (/branch/login) để đăng nhập.',
            ]);
        }

        $fallback = route('dashboard', absolute: false);
        
        if ($user->hasRole('Giao dịch viên - Thủ quỹ')) {
            $fallback = route('teller.dashboard', absolute: false);
        } elseif ($user->hasRole('Kiểm soát viên - Thanh tra')) {
            $fallback = route('auditor.dashboard', absolute: false);
        }

        return redirect()->intended($fallback);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
