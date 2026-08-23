@extends('layouts.admin')

@section('header_title', 'Tổng quan Nguồn vốn')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-2xl font-bold text-gray-800 outfit-font">Xin chào, Giám đốc Nguồn vốn!</h3>
            <p class="text-gray-500 mt-1">Chào mừng bạn đến với cổng quản lý và điều hành nguồn vốn toàn hệ thống.</p>
        </div>
        <div>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-sm transition-all-300 font-medium text-sm flex items-center">
                <i class="fas fa-file-invoice-dollar mr-2"></i> Lập lệnh điều vốn
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tổng vốn khả dụng</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">1,540 Tỷ</h4>
                </div>
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-vault"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500 font-medium flex items-center"><i class="fas fa-arrow-up mr-1 text-xs"></i> 2.4%</span>
                <span class="text-gray-400 ml-2">so với hôm qua</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Lệnh chờ duyệt</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">14</h4>
                </div>
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-gray-400">Cần xử lý ngay hôm nay</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tổng thu dự kiến</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">35 Tỷ</h4>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-arrow-trend-up"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500 font-medium flex items-center"><i class="fas fa-arrow-up mr-1 text-xs"></i> 5.1%</span>
                <span class="text-gray-400 ml-2">so với tuần trước</span>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tổng chi dự kiến</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">12 Tỷ</h4>
                </div>
                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-arrow-trend-down"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500 font-medium flex items-center"><i class="fas fa-arrow-down mr-1 text-xs"></i> 1.2%</span>
                <span class="text-gray-400 ml-2">so với tuần trước</span>
            </div>
        </div>
    </div>

    <!-- Recent Activity Table Placeholder -->
    <div class="mt-8 border border-gray-100 rounded-xl overflow-hidden shadow-sm">
        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h4 class="font-semibold text-gray-700 outfit-font">Danh sách lệnh điều chuyển chờ duyệt</h4>
            <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Xem tất cả</a>
        </div>
        <div class="p-6 text-center text-gray-400">
            <i class="fas fa-check-double text-4xl mb-3 opacity-20"></i>
            <p>Hiện không có lệnh điều chuyển nào chờ duyệt.</p>
        </div>
    </div>
</div>
@endsection
