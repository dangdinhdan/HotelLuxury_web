@extends('layouts.admin')

@section('title', 'Hồ Sơ Tài Khoản - ' . $taiKhoan->ho_ten)
@section('page_title', 'Hồ Sơ Tài Khoản')

@section('content')
@php
    $canUpdateAccount = auth()->user()->can('tai_khoan.update');
    $canAssignRole = auth()->user()->can('tai_khoan.assign_role');
    $assignedRoleIds = $taiKhoan->getEffectiveRoles()->pluck('id')->map(fn ($id) => (int) $id)->toArray();
@endphp

<div class="flex flex-col gap-space-lg max-w-4xl">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.tai-khoans.index') }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-gray-900 font-semibold">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <!-- Profile Details Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-space-lg border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-primary-container text-white text-2xl font-bold flex items-center justify-center">
                    {{ strtoupper(substr($taiKhoan->ho_ten, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-headline-sm text-xl font-bold text-gray-900">{{ $taiKhoan->ho_ten }}</h2>
                    <p class="text-xs text-gray-500 flex items-center gap-2 mt-0.5">
                        <span class="font-mono font-bold">{{ $taiKhoan->ma_tk ?? 'TK' . $taiKhoan->id }}</span>
                        <span>&bull;</span>
                        <span>{{ $taiKhoan->email }}</span>
                    </p>
                </div>
            </div>

            <!-- Delete Form -->
            @can('tai_khoan.delete')
                @if(Auth::id() !== $taiKhoan->id && $taiKhoan->id > 1)
                <form action="{{ route('admin.tai-khoans.destroy', $taiKhoan->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 text-xs font-bold transition-colors cursor-pointer">
                        Khóa / Xóa Tài Khoản
                    </button>
                </form>
                @endif
            @endcan
        </div>

        <form action="{{ route('admin.tai-khoans.update', $taiKhoan->id) }}" method="POST" class="p-space-lg space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Họ và Tên</label>
                    <input type="text" name="ho_ten" value="{{ old('ho_ten', $taiKhoan->ho_ten) }}" required {{ $canUpdateAccount ? '' : 'readonly' }} class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $taiKhoan->email) }}" required {{ $canUpdateAccount ? '' : 'readonly' }} class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Số Điện Thoại</label>
                    <input type="text" name="so_dien_thoai" value="{{ old('so_dien_thoai', $taiKhoan->so_dien_thoai) }}" {{ $canUpdateAccount ? '' : 'readonly' }} class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Địa Chỉ</label>
                    <input type="text" name="dia_chi" value="{{ old('dia_chi', $taiKhoan->dia_chi) }}" {{ $canUpdateAccount ? '' : 'readonly' }} class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                </div>
            </div>

            <!-- Phân vai trò nhiều-nhiều & trạng thái -->
            <div class="pt-4 border-t border-gray-100 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Vai Trò Đảm Nhiệm (Chọn nhiều vai trò)</label>
                    @if($canUpdateAccount && $canAssignRole)
                        <input type="hidden" name="has_role_assignment" value="1">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($vaiTros as $vt)
                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-gray-200 bg-gray-50/70 hover:bg-surface-container-low cursor-pointer">
                                <input type="checkbox" name="vai_tro_ids[]" value="{{ $vt->id }}"
                                    {{ in_array((int) $vt->id, old('vai_tro_ids', $assignedRoleIds)) ? 'checked' : '' }}
                                    {{ ($taiKhoan->id === 1 && $vt->id === 1) ? 'onclick="return false;"' : '' }}
                                    class="rounded border-gray-300 text-primary-container focus:ring-secondary">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-gray-900">{{ $vt->ten_vai_tro }}</span>
                                    <span class="text-[10px] text-gray-500">{{ $vt->id === 1 ? 'Toàn quyền hệ thống' : ($vt->quyens->count() . ' quyền hạn') }}</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($taiKhoan->getEffectiveRoles() as $role)
                                <span class="px-2.5 py-1 rounded-full bg-surface-container text-on-surface font-bold text-xs">{{ $role->ten_vai_tro }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Trạng Thái Hoạt Động</label>
                    @if($canUpdateAccount && $canAssignRole)
                        <select name="trang_thai" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                            <option value="hoat_dong" {{ $taiKhoan->trang_thai === 'hoat_dong' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="khoa" {{ $taiKhoan->trang_thai === 'khoa' ? 'selected' : '' }}>Tạm khóa</option>
                        </select>
                    @else
                        <div class="px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold">
                            {{ $taiKhoan->trang_thai === 'hoat_dong' ? 'Hoạt động' : 'Tạm khóa' }}
                        </div>
                    @endif
                </div>
            </div>

            @if($canUpdateAccount)
            <div class="pt-3 border-t border-gray-100 flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary-container text-white text-xs font-bold hover:bg-black shadow-md transition-all cursor-pointer">
                    Cập Nhật Thông Tin
                </button>
            </div>
            @endif
        </form>
    </div>
</div>
@endsection
