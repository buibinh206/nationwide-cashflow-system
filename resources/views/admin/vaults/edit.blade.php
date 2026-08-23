@extends('layouts.admin')

@section('header_title', 'Chỉnh sửa Kho quỹ / Két sắt')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.branches.show', $branch) }}" class="text-gray-400 hover:text-blue-600 transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="text-xl font-bold text-gray-800 outfit-font">Chỉnh sửa: {{ $vault->name }}</h3>
    </div>

    <form action="{{ route('admin.branches.vaults.update', [$branch, $vault]) }}" method="POST" class="bg-white border border-gray-100 rounded-xl shadow-sm p-6 md:p-8">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Mã Kho -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mã Kho/Két <span class="text-red-500">*</span></label>
                <input type="text" name="code" value="{{ old('code', $vault->code) }}" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Tên Kho -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên Kho/Két <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $vault->name) }}" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Hạn mức Min -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hạn mức Tối thiểu (VNĐ) <span class="text-red-500">*</span></label>
                <input type="number" name="min_cash_limit" value="{{ old('min_cash_limit', (int) $vault->min_cash_limit) }}" min="0" step="1" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                @error('min_cash_limit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Hạn mức Max -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hạn mức Tối đa (VNĐ) <span class="text-red-500">*</span></label>
                <input type="number" name="max_cash_limit" value="{{ old('max_cash_limit', (int) $vault->max_cash_limit) }}" min="0" step="1" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                @error('max_cash_limit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Trạng thái -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                <div class="mt-2 flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $vault->is_active) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Đang hoạt động</label>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-gray-100">
            <a href="{{ route('admin.branches.show', $branch) }}" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-medium transition-colors shadow-sm">
                Hủy bỏ
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 font-medium transition-colors shadow-sm">
                Cập nhật thông tin
            </button>
        </div>
    </form>
</div>
@endsection
