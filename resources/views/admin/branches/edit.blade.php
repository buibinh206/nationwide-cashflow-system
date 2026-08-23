@extends('layouts.admin')

@section('header_title', 'Chỉnh sửa Chi nhánh / PGD')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.branches.index') }}" class="text-gray-400 hover:text-blue-600 transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="text-xl font-bold text-gray-800 outfit-font">Chỉnh sửa: {{ $branch->name }}</h3>
    </div>

    <form action="{{ route('admin.branches.update', $branch) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-100 rounded-xl shadow-sm p-6 md:p-8" x-data="{ imageUrl: '{{ old('image_url', $branch->image_url) }}', handleFileChange(event) { if (event.target.files.length > 0) { this.imageUrl = URL.createObjectURL(event.target.files[0]); } } }">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cột trái: Thông tin chung -->
            <div class="lg:col-span-2 space-y-5">
                <h4 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-2">Thông tin chung</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Mã CN -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mã Chi nhánh/PGD <span class="text-red-500">*</span></label>
                        <input type="text" name="code" value="{{ old('code', $branch->code) }}" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tên CN -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tên Chi nhánh/PGD <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $branch->name) }}" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Loại -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Loại hình <span class="text-red-500">*</span></label>
                        <select name="type" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                            <option value="CN" {{ old('type', $branch->type) == 'CN' ? 'selected' : '' }}>Chi nhánh (Branch)</option>
                            <option value="PGD" {{ old('type', $branch->type) == 'PGD' ? 'selected' : '' }}>Phòng giao dịch (Transaction Office)</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tỉnh thành -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tỉnh/Thành phố <span class="text-red-500">*</span></label>
                        <input type="text" name="province" value="{{ old('province', $branch->province) }}" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                        @error('province') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Địa chỉ -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ cụ thể</label>
                        <input type="text" name="address" value="{{ old('address', $branch->address) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Hotline -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Số Hotline</label>
                        <input type="text" name="hotline" value="{{ old('hotline', $branch->hotline) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm">
                        @error('hotline') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Trạng thái -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                        <div class="mt-2 flex items-center h-10">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $branch->is_active) ? 'checked' : '' }} class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 shadow-sm cursor-pointer">
                            <label for="is_active" class="ml-2 text-sm text-gray-800 font-medium cursor-pointer">Đang hoạt động</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Cột phải: Hình ảnh -->
            <div class="lg:col-span-1">
                <h4 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-2 mb-4">Hình ảnh Chi nhánh</h4>
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">
                    <!-- Khung Preview -->
                    <div class="w-full aspect-video rounded-lg border-2 border-dashed border-gray-300 bg-white flex flex-col items-center justify-center overflow-hidden mb-5 relative">
                        <template x-if="imageUrl">
                            <img :src="imageUrl" class="w-full h-full object-cover absolute inset-0" @@error="$el.style.display='none'; $el.src=''">
                        </template>
                        <template x-if="!imageUrl">
                            <div class="text-center p-4">
                                <i class="fas fa-image text-gray-300 text-3xl mb-2 block"></i>
                                <span class="text-xs text-gray-400">Chưa có hình ảnh</span>
                            </div>
                        </template>
                    </div>

                    <!-- Input tải file -->
                    <div class="mb-4">
                        <label class="text-xs text-gray-600 block mb-1.5 font-medium">1. Tải ảnh từ máy tính</label>
                        <input type="file" name="image_file" accept="image/*" @change="handleFileChange" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-200 rounded-lg bg-white cursor-pointer shadow-sm">
                        @error('image_file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="relative py-2 flex items-center justify-center">
                        <div class="absolute inset-0 flex items-center" aria-hidden="true">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center bg-gray-50 px-2">
                            <span class="text-[10px] font-bold text-gray-400 uppercase">Hoặc</span>
                        </div>
                    </div>

                    <!-- Input URL -->
                    <div class="mt-3">
                        <label class="text-xs text-gray-600 block mb-1.5 font-medium">2. Dán Link ảnh (URL)</label>
                        <input type="url" name="image_url" x-model="imageUrl" class="w-full text-sm rounded-lg border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 transition-all shadow-sm" placeholder="https://...">
                        @error('image_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-gray-100">
            <a href="{{ route('admin.branches.index') }}" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-medium transition-colors shadow-sm">
                Hủy bỏ
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 font-medium transition-colors shadow-sm">
                Cập nhật thông tin
            </button>
        </div>
    </form>
</div>
@endsection
