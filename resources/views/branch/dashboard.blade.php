@extends('layouts.admin')

@section('header_title', 'Tổng quan Chi nhánh')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-2xl font-bold text-gray-800 outfit-font">Xin chào, Giám đốc Chi nhánh!</h3>
            <p class="text-gray-500 mt-1">Chào mừng bạn đến với cổng điều hành hoạt động tại chi nhánh.</p>
        </div>
        <div>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-sm transition-all-300 font-medium text-sm flex items-center">
                <i class="fas fa-file-invoice mr-2"></i> Lập yêu cầu tiếp quỹ
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tồn quỹ hiện tại</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">12.5 Tỷ</h4>
                </div>
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-sack-dollar"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500 font-medium flex items-center"><i class="fas fa-check-circle mr-1 text-xs"></i> An toàn</span>
                <span class="text-gray-400 ml-2">Đạt định mức</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Hạn mức tối đa</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">15 Tỷ</h4>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-scale-balanced"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-gray-400">Được duyệt bởi Hội sở</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Thu trong ngày</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">3.2 Tỷ</h4>
                </div>
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-arrow-right-to-bracket"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-indigo-500 font-medium flex items-center">45</span>
                <span class="text-gray-400 ml-2">giao dịch</span>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm hover:shadow-md transition-all-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Chi trong ngày</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-2">1.8 Tỷ</h4>
                </div>
                <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-arrow-right-from-bracket"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-rose-500 font-medium flex items-center">28</span>
                <span class="text-gray-400 ml-2">giao dịch</span>
            </div>
        </div>
    </div>

    <!-- Recent Activity Table Placeholder -->
    <div class="mt-8 border border-gray-100 rounded-xl overflow-hidden shadow-sm">
        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h4 class="font-semibold text-gray-700 outfit-font">Yêu cầu tiếp quỹ gần đây</h4>
            <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Xem lịch sử</a>
        </div>
        <div class="p-6 text-center text-gray-400">
            <i class="fas fa-file-invoice text-4xl mb-3 opacity-20"></i>
            <p>Không có yêu cầu tiếp quỹ nào trong 7 ngày qua.</p>
        </div>
    </div>
</div>
@endsection
