@extends('layouts.admin')

@section('header_title', 'Tổng quan hệ thống')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-2xl font-bold text-gray-800 outfit-font">Xin chào, Admin!</h3>
            <p class="text-gray-500 mt-1">Chào mừng bạn trở lại cổng quản trị hệ thống.</p>
        </div>
        <div>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-sm transition-all-300 font-medium text-sm flex items-center">
                <i class="fas fa-plus mr-2"></i> Thêm mới
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tổng doanh thu</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">$24,500</h4>
                </div>
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500 font-medium flex items-center"><i class="fas fa-arrow-up mr-1 text-xs"></i> 12%</span>
                <span class="text-gray-400 ml-2">so với tháng trước</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Người dùng mới</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">1,250</h4>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500 font-medium flex items-center"><i class="fas fa-arrow-up mr-1 text-xs"></i> 5.2%</span>
                <span class="text-gray-400 ml-2">so với tháng trước</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Giao dịch</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">8,432</h4>
                </div>
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-exchange-alt"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-red-500 font-medium flex items-center"><i class="fas fa-arrow-down mr-1 text-xs"></i> 1.1%</span>
                <span class="text-gray-400 ml-2">so với tháng trước</span>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tỷ lệ hoàn thành</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">98.5%</h4>
                </div>
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500 font-medium flex items-center"><i class="fas fa-arrow-up mr-1 text-xs"></i> 0.5%</span>
                <span class="text-gray-400 ml-2">so với tháng trước</span>
            </div>
        </div>
    </div>

    <!-- Recent Activity Table Placeholder -->
    <div class="mt-8 border border-gray-100 rounded-xl overflow-hidden shadow-sm">
        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100">
            <h4 class="font-semibold text-gray-700 outfit-font">Giao dịch gần đây</h4>
        </div>
        <div class="p-6 text-center text-gray-400">
            <i class="fas fa-inbox text-4xl mb-3 opacity-20"></i>
            <p>Chưa có dữ liệu để hiển thị.</p>
        </div>
    </div>
</div>
@endsection
