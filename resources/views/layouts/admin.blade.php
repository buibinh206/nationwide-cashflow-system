<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Nationwide Cashflow System') }} - Admin Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|outfit:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .outfit-font { font-family: 'Outfit', sans-serif; }
        
        /* Custom Navy Color for Sidebar */
        .bg-navy { background-color: #0B1C3C; }
        .text-navy { color: #0B1C3C; }
        .hover-bg-navy-light:hover { background-color: #1a2f58; }
        
        /* Transitions for smooth hover effects */
        .transition-all-300 { transition: all 0.3s ease; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar (Navy Blue) -->
        <aside class="w-64 bg-navy text-white flex flex-col transition-all-300 shadow-xl z-20 hidden md:flex">
            <!-- Logo Area -->
            <div class="h-20 flex items-center border-b border-white/10 px-5">
                <div class="flex items-center gap-3 w-full">
                    <!-- Icon -->
                    <div class="text-[#38bdf8] flex-shrink-0">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 22h16" />
                            <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18" />
                            <path d="M10 22v-4a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v4" />
                            <path d="M10 7h.01" />
                            <path d="M14 7h.01" />
                            <path d="M10 11h.01" />
                            <path d="M14 11h.01" />
                        </svg>
                    </div>
                    <!-- Text -->
                    <div class="flex flex-col flex-1">
                        <div class="text-[1.15rem] font-bold outfit-font leading-none tracking-tight">
                            <span class="text-white">NATIONWIDE</span> <span class="text-[#38bdf8]">BANK</span>
                        </div>
                        <div class="text-[0.55rem] text-slate-300 font-semibold uppercase tracking-[0.08em] mt-1.5">
                            Hệ thống quản lý dòng tiền
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            @php
                $dashboardRoute = route('dashboard');
                $dashboardRouteName = 'dashboard';
                if (Auth::user()->hasRole('Quản trị hệ thống')) {
                    $dashboardRoute = route('admin.dashboard');
                    $dashboardRouteName = 'admin.dashboard';
                } elseif (Auth::user()->hasRole('Giám đốc nguồn vốn')) {
                    $dashboardRoute = route('treasury.dashboard');
                    $dashboardRouteName = 'treasury.dashboard';
                } elseif (Auth::user()->hasRole('Giám đốc chi nhánh')) {
                    $dashboardRoute = route('branch.dashboard');
                    $dashboardRouteName = 'branch.dashboard';
                }
            @endphp
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                <a href="{{ $dashboardRoute }}" class="flex items-center px-4 py-3 {{ request()->routeIs($dashboardRouteName) ? 'bg-blue-600/30 text-blue-100' : 'text-gray-300 hover:text-white hover-bg-navy-light' }} rounded-lg group transition-all-300">
                    <i class="fas fa-home w-6 text-center mr-2"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <p class="px-4 pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Quản lý</p>
                
                <a href="#" class="flex items-center px-4 py-2.5 text-gray-300 hover:text-white hover-bg-navy-light rounded-lg group transition-all-300">
                    <i class="fas fa-users w-6 text-center mr-2 text-gray-400 group-hover:text-white transition-all-300"></i>
                    <span>Người dùng</span>
                </a>
                
                <a href="#" class="flex items-center px-4 py-2.5 text-gray-300 hover:text-white hover-bg-navy-light rounded-lg group transition-all-300">
                    <i class="fas fa-money-bill-transfer w-6 text-center mr-2 text-gray-400 group-hover:text-white transition-all-300"></i>
                    <span>Giao dịch</span>
                </a>

                <a href="#" class="flex items-center px-4 py-2.5 text-gray-300 hover:text-white hover-bg-navy-light rounded-lg group transition-all-300">
                    <i class="fas fa-chart-pie w-6 text-center mr-2 text-gray-400 group-hover:text-white transition-all-300"></i>
                    <span>Báo cáo</span>
                </a>

                <a href="{{ route('admin.branches.index') }}" class="flex items-center px-4 py-2.5 text-gray-300 hover:text-white hover-bg-navy-light rounded-lg group transition-all-300 {{ request()->routeIs('admin.branches.*') || request()->routeIs('admin.vaults.*') ? 'bg-blue-600/30 text-blue-100' : '' }}">
                    <i class="fas fa-building-columns w-6 text-center mr-2 {{ request()->routeIs('admin.branches.*') || request()->routeIs('admin.vaults.*') ? 'text-white' : 'text-gray-400 group-hover:text-white' }} transition-all-300"></i>
                    <span>Chi nhánh & Kho quỹ</span>
                </a>

                <p class="px-4 pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Hệ thống</p>

                <a href="#" class="flex items-center px-4 py-2.5 text-gray-300 hover:text-white hover-bg-navy-light rounded-lg group transition-all-300">
                    <i class="fas fa-cog w-6 text-center mr-2 text-gray-400 group-hover:text-white transition-all-300"></i>
                    <span>Cài đặt</span>
                </a>
            </nav>

            <!-- Bottom Profile/Logout -->
            <div class="border-t border-white/10 p-4">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold mr-3 shadow-md">
                        {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'A' }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'Admin User' }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email ?? 'admin@system.com' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-white transition-all-300">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area (White/Gray-50) -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-50">
            
            <!-- Top Header -->
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 z-10 border-b border-gray-100">
                <div class="flex items-center">
                    <button class="md:hidden text-gray-500 hover:text-gray-700 mr-4">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-xl font-semibold text-gray-800 outfit-font">@yield('header_title', 'Dashboard')</h2>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button class="text-gray-400 hover:text-blue-600 transition-all-300 relative">
                        <i class="fas fa-bell text-lg"></i>
                        <span class="absolute -top-1 -right-1 flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                    </button>
                </div>
            </header>

            <!-- Main Content Container -->
            <div class="flex-1 overflow-y-auto p-6 md:p-8">
                <!-- Inner White Container for main dashboard views -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 min-h-[calc(100vh-10rem)]">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
</body>
</html>
