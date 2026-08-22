<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Hệ thống Quản lý Dòng tiền') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Inter', sans-serif; }
            .glass-panel {
                background: rgba(255, 255, 255, 0.03);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.08);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            }
            .input-glass {
                background: rgba(0, 0, 0, 0.2) !important;
                border: 1px solid rgba(255, 255, 255, 0.1) !important;
                color: white !important;
            }
            .input-glass:focus {
                border-color: #38bdf8 !important;
                box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2) !important;
            }
            @keyframes slideRight {
                0% { opacity: 0; transform: translateX(-40px); }
                100% { opacity: 1; transform: translateX(0); }
            }
            .animate-slide-right {
                animation: slideRight 0.8s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
            }
            .delay-100 { animation-delay: 100ms; }
            .delay-200 { animation-delay: 200ms; }
            .delay-300 { animation-delay: 300ms; }
            /* Start elements hidden before animation */
            .animate-slide-right { opacity: 0; }
        </style>
    </head>
    <body class="antialiased bg-slate-950 min-h-screen text-gray-100 flex">
        
        <!-- Left Side: Image (Hidden on mobile) -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-slate-900 overflow-hidden group">
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-[15s] group-hover:scale-110" style="background-image: url('{{ asset('images/bank_building.png') }}');"></div>
            <!-- Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/40 to-slate-900/80"></div>
            
            <!-- Logo inside the image -->
            <div class="absolute top-10 left-10 z-10">
                <a href="/" class="flex items-center gap-3 outline-none group-hover:scale-105 transition-transform duration-500">
                    <svg class="w-10 h-10 text-sky-400 drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <div class="text-left">
                        <h1 class="text-2xl font-bold tracking-tight text-white drop-shadow-md">NATIONWIDE <span class="text-sky-400">BANK</span></h1>
                        <p class="text-[0.65rem] text-sky-200 font-semibold tracking-widest mt-0.5 uppercase drop-shadow-md">Hệ Thống Quản Lý Dòng Tiền</p>
                    </div>
                </a>
            </div>
            
            <div class="absolute bottom-12 left-12 right-12 z-10 border-l-4 border-sky-500 pl-6 backdrop-blur-md bg-slate-900/30 p-6 rounded-r-2xl transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-700 delay-100">
                <h2 class="text-3xl font-bold text-white mb-2 drop-shadow-lg">Quản trị dòng tiền toàn diện</h2>
                <p class="text-sky-100 text-sm leading-relaxed drop-shadow-md font-medium">
                    Nền tảng bảo mật cấp độ cao dành riêng cho nghiệp vụ ngân hàng. Kiểm soát, phân tích và tối ưu hóa nguồn vốn theo thời gian thực.
                </p>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center relative overflow-hidden bg-slate-950 px-4">
            <!-- Decorative Background for right side -->
            <div class="absolute top-[-20%] left-[-10%] w-[80%] h-[80%] rounded-full bg-blue-600/10 blur-[150px] pointer-events-none"></div>
            <div class="absolute bottom-[-20%] right-[-10%] w-[80%] h-[80%] rounded-full bg-indigo-600/10 blur-[150px] pointer-events-none"></div>
            <div class="absolute top-[40%] left-[50%] w-[60%] h-[60%] rounded-full bg-sky-500/5 blur-[120px] transform -translate-x-1/2 pointer-events-none"></div>
            
            <!-- Mobile Logo (Hidden on desktop) -->
            <div class="lg:hidden mb-10 transition-transform hover:scale-105 duration-300 relative z-10 animate-slide-right">
                <a href="/" class="flex items-center gap-3 outline-none">
                    <svg class="w-9 h-9 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <div class="text-left">
                        <h1 class="text-2xl font-bold tracking-tight text-white">NATIONWIDE <span class="text-sky-400">BANK</span></h1>
                        <p class="text-[0.65rem] text-slate-400 font-semibold tracking-widest mt-0.5 uppercase">Hệ Thống Quản Lý Dòng Tiền</p>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-10 glass-panel rounded-3xl transition-all duration-300 hover:border-white/20 relative z-10 shadow-2xl shadow-sky-900/10 animate-slide-right delay-100">
                {{ $slot }}
            </div>
            
            <div class="mt-10 text-xs text-slate-500 font-medium tracking-wide relative z-10 animate-slide-right delay-200">
                &copy; {{ date('Y') }} NATIONWIDE BANK. BẢO MẬT CẤP ĐỘ CAO.
            </div>
        </div>
    </body>
</html>
