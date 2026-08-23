@extends('layouts.admin')

@section('header_title', 'Quản lý Chi nhánh & Phòng giao dịch')

@section('content')
<div class="space-y-6">
    <!-- Action Bar -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-gray-800 outfit-font">Danh sách Chi nhánh / PGD</h3>
            <p class="text-gray-500 mt-1 text-sm">Quản lý mạng lưới chi nhánh và số lượng kho quỹ trên toàn quốc.</p>
        </div>
        <div>
            <a href="{{ route('admin.branches.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-sm transition-all-300 font-medium text-sm flex items-center">
                <i class="fas fa-plus mr-2"></i> Thêm mới
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-xl border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    <!-- Data Table -->
    <div class="border border-gray-100 rounded-xl overflow-hidden shadow-sm bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50/80 border-b border-gray-100 uppercase tracking-wider text-gray-500 font-semibold text-xs">
                    <tr>
                        <th class="px-6 py-4">Mã CN/PGD</th>
                        <th class="px-6 py-4">Tên chi nhánh</th>
                        <th class="px-6 py-4">Loại</th>
                        <th class="px-6 py-4">Tỉnh/Thành phố</th>
                        <th class="px-6 py-4 text-center">Số kho quỹ</th>
                        <th class="px-6 py-4">Trạng thái</th>
                        <th class="px-6 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($branches as $branch)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $branch->code }}</td>
                            <td class="px-6 py-4 text-blue-600 font-medium hover:underline">
                                <a href="{{ route('admin.branches.show', $branch) }}">{{ $branch->name }}</a>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $branch->type == 'CN' ? 'bg-indigo-50 text-indigo-700' : 'bg-orange-50 text-orange-700' }}">
                                    {{ $branch->type == 'CN' ? 'Chi nhánh' : 'Phòng GD' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $branch->province }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-gray-100 text-gray-700 px-2.5 py-1 rounded-full text-xs font-bold">{{ $branch->vaults_count }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($branch->is_active)
                                    <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-green-50 text-green-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Hoạt động
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-red-50 text-red-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Đã khóa
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.branches.edit', $branch) }}" class="text-blue-500 hover:text-blue-700 p-1" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.branches.destroy', $branch) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa chi nhánh này không? Lưu ý: Mọi kho quỹ thuộc chi nhánh cũng sẽ bị xóa.');">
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
                            <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                <i class="fas fa-building text-4xl mb-3 opacity-20"></i>
                                <p>Chưa có dữ liệu chi nhánh. Nhấn "Thêm mới" để tạo chi nhánh đầu tiên.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
