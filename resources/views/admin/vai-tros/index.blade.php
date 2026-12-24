@extends('layouts.admin')

@section('title', 'Phân Quyền Vai Trò (RBAC)')
@section('page_title', 'Phân Quyền Vai Trò')

@section('content')
<div class="flex flex-col gap-space-lg">
    <!-- Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-surface-container-lowest p-space-lg rounded-xl shadow-sm border border-gray-100">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-[11px] uppercase tracking-wider text-secondary font-bold">Kiểm Soát Truy Cập RBAC</span>
            </div>
            <h1 class="font-headline-lg text-2xl font-bold text-on-surface tracking-tight">Ma Trận Vai Trò &amp; Quyền Hạn</h1>
            <p class="text-xs text-on-surface-variant">Quản lý chức vụ và phân quyền chi tiết cho từng hành động trong hệ thống (1 tài khoản có thể giữ nhiều vai trò)</p>
        </div>

        @can('vai_tro.create')
        <a href="{{ route('admin.vai-tros.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-primary-container text-white text-xs font-bold shadow-md hover:bg-black transition-all shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Thêm Vai Trò Mới</span>
        </a>
        @endcan
    </div>

    <!-- Table of Roles -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-surface-container-low border-b border-gray-100 text-on-surface-variant font-bold uppercase text-[10px] tracking-wider">
                        <th class="py-3.5 px-4">ID</th>
                        <th class="py-3.5 px-4">Tên Vai Trò</th>
                        <th class="py-3.5 px-4">Tài Khoản</th>
                        <th class="py-3.5 px-4">Quyền Hạn Được Cấp</th>
                        <th class="py-3.5 px-4">Ngày Tạo</th>
                        <th class="py-3.5 px-4 text-right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($vaiTros as $vt)
                    @php
                        $assignedIds = $vt->quyens->pluck('id')->values();
                        $groupedNames = $vt->quyens->groupBy('nhom');
                    @endphp
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="py-3.5 px-4 font-bold text-outline">#{{ $vt->id }}</td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-on-surface text-sm">{{ $vt->ten_vai_tro }}</span>
                                @if($vt->id === 1)
                                    <span class="px-2 py-0.5 rounded-full bg-red-50 text-red-700 text-[10px] font-bold">Toàn quyền</span>
                                @elseif($vt->id <= 3)
                                    <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold">Mặc định</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-bold text-[11px]">
                                {{ $vt->tai_khoans_count }} tài khoản
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($vt->id === 1)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-[11px]">
                                    <span class="material-symbols-outlined text-[14px]">verified_user</span>
                                    Tất cả ({{ $quyenGroups->flatten()->count() }} quyền)
                                </span>
                            @elseif($vt->quyens->isEmpty())
                                <span class="text-outline italic">Chưa cấp quyền quản trị (Cổng khách hàng)</span>
                            @else
                                <div class="flex flex-wrap gap-1 max-w-xl">
                                    @foreach($groupedNames as $nhom => $items)
                                        <span class="px-2 py-0.5 rounded-md bg-surface-container text-on-surface text-[10px] font-semibold" title="{{ $items->pluck('ten_quyen')->implode(', ') }}">
                                            {{ $nhom }} ({{ $items->count() }})
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-on-surface-variant whitespace-nowrap">{{ $vt->created_at?->format('d/m/Y') }}</td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1">
                                @can('vai_tro.update')
                                <a href="{{ route('admin.vai-tros.edit', $vt->id) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container font-semibold text-xs transition-colors"
                                   title="Chỉnh sửa & phân quyền">
                                    <span class="material-symbols-outlined text-[16px]">tune</span>
                                    <span>Phân Quyền</span>
                                </a>
                                @endcan
                                @can('vai_tro.delete')
                                    @if($vt->id > 3)
                                    <form action="{{ route('admin.vai-tros.destroy', $vt->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vai trò này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer" title="Xóa">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
