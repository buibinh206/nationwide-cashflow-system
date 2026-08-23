@extends('layouts.admin')

@section('header_title', 'Chi tiết Chi nhánh & Kho quỹ')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.branches.index') }}" class="text-gray-400 hover:text-blue-600 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h3 class="text-xl font-bold text-gray-800 outfit-font">{{ $branch->name }}</h3>
                <p class="text-gray-500 mt-0.5 text-sm">Mã: {{ $branch->code }} &bull; {{ $branch->type == 'CN' ? 'Chi nhánh' : 'Phòng giao dịch' }}</p>
            </div>
        </div>
        <div>
            <a href="{{ route('admin.branches.edit', $branch) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg shadow-sm transition-all-300 font-medium text-sm flex items-center">
                <i class="fas fa-edit mr-2"></i> Chỉnh sửa CN
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-xl border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Thông tin chi nhánh -->
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6 lg:col-span-1">
            <h4 class="font-semibold text-gray-800 border-b border-gray-100 pb-3 mb-4 outfit-font">Thông tin chung</h4>
            
            @if ($branch->image_url)
            <div class="mb-5 rounded-lg overflow-hidden border border-gray-200">
                <img src="{{ $branch->image_url }}" alt="{{ $branch->name }}" class="w-full h-40 object-cover">
            </div>
            @endif

            <ul class="space-y-4 text-sm">
                <li>
                    <span class="block text-gray-500 mb-1">Tỉnh/Thành phố</span>
                    <span class="font-medium text-gray-800">{{ $branch->province }}</span>
                </li>
                <li>
                    <span class="block text-gray-500 mb-1">Địa chỉ cụ thể</span>
                    <span class="font-medium text-gray-800">{{ $branch->address ?: 'Chưa cập nhật' }}</span>
                </li>
                <li>
                    <span class="block text-gray-500 mb-1">Số Hotline</span>
                    <span class="font-medium text-gray-800">{{ $branch->hotline ?: 'Chưa cập nhật' }}</span>
                </li>
                <li>
                    <span class="block text-gray-500 mb-1">Trạng thái hoạt động</span>
                    @if ($branch->is_active)
                        <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-green-50 text-green-700">Đang hoạt động</span>
                    @else
                        <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-red-50 text-red-700">Đã khóa</span>
                    @endif
                </li>
            </ul>
        </div>

        <!-- Danh sách Kho quỹ -->
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6 lg:col-span-2">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
                <h4 class="font-semibold text-gray-800 outfit-font">Danh sách Kho quỹ / Két sắt</h4>
                <a href="{{ route('admin.branches.vaults.create', $branch) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 bg-blue-50 px-3 py-1.5 rounded-lg transition-colors">
                    <i class="fas fa-plus mr-1"></i> Thêm kho/két mới
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="text-gray-500 uppercase tracking-wider font-semibold text-xs border-b border-gray-100">
                        <tr>
                            <th class="pb-3">Mã kho</th>
                            <th class="pb-3">Tên kho/két</th>
                            <th class="pb-3 text-right">Hạn mức tối thiểu</th>
                            <th class="pb-3 text-right">Hạn mức tối đa</th>
                            <th class="pb-3 text-center">Trạng thái</th>
                            <th class="pb-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($branch->vaults as $vault)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="py-4 font-medium text-gray-800">{{ $vault->code }}</td>
                                <td class="py-4 text-gray-700">{{ $vault->name }}</td>
                                <td class="py-4 text-right font-medium text-orange-600">{{ number_format($vault->min_cash_limit) }} VNĐ</td>
                                <td class="py-4 text-right font-medium text-green-600">{{ number_format($vault->max_cash_limit) }} VNĐ</td>
                                <td class="py-4 text-center">
                                    @if ($vault->is_active)
                                        <i class="fas fa-check-circle text-green-500" title="Hoạt động"></i>
                                    @else
                                        <i class="fas fa-times-circle text-red-500" title="Khóa"></i>
                                    @endif
                                </td>
                                <td class="py-4 text-right space-x-2">
                                    <a href="{{ route('admin.branches.vaults.edit', [$branch, $vault]) }}" class="text-blue-500 hover:text-blue-700 p-1" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.branches.vaults.destroy', [$branch, $vault]) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa kho quỹ này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 p-1" title="Xóa">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400">
                                    <p>Chi nhánh này chưa thiết lập kho quỹ/két sắt nào.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
