<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-white">Khôi Phục Mật Khẩu</h2>
        <p class="text-sm text-slate-300 mt-2 leading-relaxed">
            Quên mật khẩu? Không vấn đề gì. Vui lòng cung cấp địa chỉ email của bạn, hệ thống sẽ gửi một liên kết bảo mật để bạn thiết lập lại mật khẩu mới.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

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
                   autofocus 
                   placeholder="Nhập email của bạn" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-400" />
        </div>

        <div class="pt-4 flex flex-col gap-3">
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-semibold text-white bg-sky-600 hover:bg-sky-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 focus:ring-offset-slate-900 transition-all transform active:scale-[0.98]">
                GỬI LIÊN KẾT KHÔI PHỤC
            </button>
            <a href="{{ route('login') }}" class="w-full flex justify-center py-3 px-4 rounded-xl text-sm font-medium text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 transition-colors">
                Quay lại đăng nhập
            </a>
        </div>
    </form>
</x-guest-layout>
