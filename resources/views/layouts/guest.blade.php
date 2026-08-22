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
        </style>
    </head>
    <body class="antialiased bg-slate-950 min-h-screen relative overflow-hidden text-gray-100">
        
        <!-- Decorative Background -->
        <div class="fixed inset-0 z-0">
            <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] rounded-full bg-blue-600/20 blur-[150px]"></div>
            <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] rounded-full bg-indigo-600/20 blur-[150px]"></div>
            <div class="absolute top-[40%] left-[50%] w-[40%] h-[40%] rounded-full bg-sky-500/10 blur-[120px] transform -translate-x-1/2"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10 px-4">
            <div class="mb-10 transition-transform hover:scale-105 duration-300">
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

            <div class="w-full sm:max-w-md px-8 py-10 glass-panel sm:rounded-3xl transition-all duration-300 hover:border-white/20">
                {{ $slot }}
            </div>
            
            <div class="mt-10 text-xs text-slate-400 font-medium tracking-wide">
                &copy; {{ date('Y') }} NATIONWIDE BANK. BẢO MẬT CẤP ĐỘ CAO.
            </div>
        </div>
    </body>
</html>
