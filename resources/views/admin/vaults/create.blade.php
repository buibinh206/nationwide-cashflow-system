@extends('layouts.admin')

@section('header_title', 'Thêm mới Kho quỹ / Két sắt')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.branches.show', $branch) }}" class="text-gray-400 hover:text-blue-600 transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="text-xl font-bold text-gray-800 outfit-font">Thêm kho quỹ cho: {{ $branch->name }}</h3>
    </div>

    <form action="{{ route('admin.branches.vaults.store', $branch) }}" method="POST" class="bg-white border border-gray-100 rounded-xl shadow-sm p-6 md:p-8">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Mã Kho -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mã Kho/Két <span class="text-red-500">*</span></label>
                <input type="text" name="code" value="{{ old('code') }}" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm" placeholder="VD: KQ01">
                @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Tên Kho -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên Kho/Két <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm" placeholder="VD: Két sắt số 1">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Hạn mức Min -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hạn mức Tối thiểu (VNĐ) <span class="text-red-500">*</span></label>
                <input type="number" name="min_cash_limit" value="{{ old('min_cash_limit', 0) }}" min="0" step="1" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                @error('min_cash_limit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Hạn mức Max -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hạn mức Tối đa (VNĐ) <span class="text-red-500">*</span></label>
                <input type="number" name="max_cash_limit" value="{{ old('max_cash_limit', 0) }}" min="0" step="1" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                @error('max_cash_limit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <input type="hidden" name="is_active" value="1">
        </div>

        <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-gray-100">
            <a href="{{ route('admin.branches.show', $branch) }}" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-medium transition-colors shadow-sm">
                Hủy bỏ
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 font-medium transition-colors shadow-sm">
                Lưu thông tin
            </button>
        </div>
    </form>
</div>
@endsection
