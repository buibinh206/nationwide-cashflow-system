<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-white">Đăng Nhập</h2>
        <p class="text-sm text-slate-400 mt-1">Vui lòng điền thông tin để truy cập hệ thống</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1">
                Tên đăng nhập (Email)
            </label>
            <input id="email" 
                   class="input-glass block w-full rounded-xl px-4 py-3 text-sm focus:outline-none transition-shadow" 
                   type="email" 
                   name="email" 
                   :value="old('email')" 
                   required 
                   autofocus 
                   autocomplete="username" 
                   placeholder="Nhập email của bạn" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-400" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-1">
                <label for="password" class="block text-sm font-medium text-slate-300">
                    Mật khẩu
                </label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-sky-400 hover:text-sky-300 transition-colors" href="{{ route('password.request') }}">
                        Quên mật khẩu?
                    </a>
                @endif
            </div>

            <input id="password" 
                   class="input-glass block w-full rounded-xl px-4 py-3 text-sm focus:outline-none transition-shadow"
                   type="password"
                   name="password"
                   required 
                   autocomplete="current-password" 
                   placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-400" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <div class="relative flex items-center justify-center w-5 h-5">
                    <input id="remember_me" type="checkbox" class="peer appearance-none w-5 h-5 border border-slate-600 rounded bg-slate-800/50 checked:bg-sky-500 checked:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 transition-all" name="remember">
                    <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span class="ms-3 text-sm text-slate-400 group-hover:text-slate-200 transition-colors">Ghi nhớ đăng nhập</span>
            </label>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-semibold text-white bg-sky-600 hover:bg-sky-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 focus:ring-offset-slate-900 transition-all transform active:scale-[0.98]">
                ĐĂNG NHẬP VÀO HỆ THỐNG
            </button>
        </div>
        
        <div class="text-center mt-6">
            <p class="text-sm text-slate-400">
                Nhân sự mới? 
                <a href="{{ route('register') }}" class="font-medium text-sky-400 hover:text-sky-300 transition-colors">Đăng ký tài khoản</a>
            </p>
        </div>
    </form>
</x-guest-layout>
