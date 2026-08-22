<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-white">Đăng Ký Tài Khoản</h2>
        <p class="text-sm text-slate-400 mt-1">Hệ thống sẽ cấp quyền Giao dịch viên mặc định</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-slate-300 mb-1">
                Họ và tên
            </label>
            <input id="name" 
                   class="input-glass block w-full rounded-xl px-4 py-3 text-sm focus:outline-none transition-shadow" 
                   type="text" 
                   name="name" 
                   :value="old('name')" 
                   required 
                   autofocus 
                   autocomplete="name" 
                   placeholder="Nhập họ và tên đầy đủ" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-rose-400" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1">
                Địa chỉ Email
            </label>
            <input id="email" 
                   class="input-glass block w-full rounded-xl px-4 py-3 text-sm focus:outline-none transition-shadow" 
                   type="email" 
                   name="email" 
                   :value="old('email')" 
                   required 
                   autocomplete="username" 
                   placeholder="email@bank.local" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-400" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-1">
                Mật khẩu bảo mật
            </label>
            <input id="password" 
                   class="input-glass block w-full rounded-xl px-4 py-3 text-sm focus:outline-none transition-shadow"
                   type="password"
                   name="password"
                   required 
                   autocomplete="new-password" 
                   placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-400" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-1">
                Xác nhận mật khẩu
            </label>
            <input id="password_confirmation" 
                   class="input-glass block w-full rounded-xl px-4 py-3 text-sm focus:outline-none transition-shadow"
                   type="password"
                   name="password_confirmation"
                   required 
                   autocomplete="new-password" 
                   placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-rose-400" />
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-semibold text-white bg-sky-600 hover:bg-sky-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 focus:ring-offset-slate-900 transition-all transform active:scale-[0.98]">
                TẠO HỒ SƠ NHÂN SỰ
            </button>
        </div>
        
        <div class="text-center mt-6">
            <p class="text-sm text-slate-400">
                Đã có tài khoản? 
                <a href="{{ route('login') }}" class="font-medium text-sky-400 hover:text-sky-300 transition-colors">Quay lại đăng nhập</a>
            </p>
        </div>
    </form>
</x-guest-layout>
