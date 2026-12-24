@extends('layouts.admin')

@section('title', 'Thêm Tài Khoản Mới')
@section('page_title', 'Thêm Tài Khoản Mới')

@section('content')
@php
    $canAssignRole = auth()->user()->can('tai_khoan.assign_role');
    $selectedRoleIds = collect(old('vai_tro_ids', [3]))->map(fn ($id) => (int) $id)->toArray();
@endphp

<div class="flex flex-col gap-space-lg max-w-4xl">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.tai-khoans.index') }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-gray-900 font-semibold">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-space-lg border-b border-gray-100 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[28px]">person_add</span>
            </div>
            <div>
                <h2 class="font-headline-sm text-xl font-bold text-gray-900">Tạo Tài Khoản Mới</h2>
                <p class="text-xs text-gray-500 mt-0.5">Khai báo thông tin đăng nhập, mật khẩu và phân quyền truy cập cho người dùng</p>
            </div>
        </div>

        <form action="{{ route('admin.tai-khoans.store') }}" method="POST" class="p-space-lg space-y-5">
            @csrf

            <!-- Thông tin cơ bản -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">
                        Họ và Tên <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="ho_ten" value="{{ old('ho_ten') }}" required placeholder="VD: Nguyễn Văn A"
                        class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                    @error('ho_ten')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="VD: nhanvien@aurahotel.vn"
                        class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                    @error('email')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Số Điện Thoại</label>
                    <input type="text" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}" placeholder="VD: 0901234567"
                        class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                    @error('so_dien_thoai')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Địa Chỉ</label>
                    <input type="text" name="dia_chi" value="{{ old('dia_chi') }}" placeholder="Nhập địa chỉ liên hệ..."
                        class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                    @error('dia_chi')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Mật khẩu -->
            <div class="pt-4 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">
                        Mật Khẩu <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="input-mat-khau" type="password" name="mat_khau" required minlength="6" placeholder="Tối thiểu 6 ký tự"
                            class="w-full px-3.5 py-2.5 pr-10 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                        <button type="button" data-toggle-password="input-mat-khau"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 cursor-pointer" title="Hiện/Ẩn mật khẩu">
                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                        </button>
                    </div>
                    @error('mat_khau')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">
                        Xác Nhận Mật Khẩu <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="input-mat-khau-confirmation" type="password" name="mat_khau_confirmation" required minlength="6" placeholder="Nhập lại mật khẩu"
                            class="w-full px-3.5 py-2.5 pr-10 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                        <button type="button" data-toggle-password="input-mat-khau-confirmation"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 cursor-pointer" title="Hiện/Ẩn mật khẩu">
                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Phân vai trò nhiều-nhiều & trạng thái -->
            <div class="pt-4 border-t border-gray-100 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">
                        Vai Trò Đảm Nhiệm (Chọn nhiều vai trò) @if($canAssignRole)<span class="text-red-500">*</span>@endif
                    </label>
                    @if($canAssignRole)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($vaiTros as $vt)
                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-gray-200 bg-gray-50/70 hover:bg-surface-container-low cursor-pointer">
                                <input type="checkbox" name="vai_tro_ids[]" value="{{ $vt->id }}"
                                    {{ in_array((int) $vt->id, $selectedRoleIds, true) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-primary-container focus:ring-secondary">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-gray-900">{{ $vt->ten_vai_tro }}</span>
                                    <span class="text-[10px] text-gray-500">{{ $vt->id === 1 ? 'Toàn quyền hệ thống' : ($vt->quyens->count() . ' quyền hạn') }}</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        @error('vai_tro_ids')
                            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                        @error('vai_tro_ids.*')
                            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    @else
                        <div class="px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold text-gray-700">
                            Khách hàng (mặc định — tài khoản của bạn không có quyền phân vai trò)
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Trạng Thái Hoạt Động</label>
                    @if($canAssignRole)
                        <select name="trang_thai" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-primary-container focus:outline-none">
                            <option value="hoat_dong" {{ old('trang_thai', 'hoat_dong') === 'hoat_dong' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="khoa" {{ old('trang_thai') === 'khoa' ? 'selected' : '' }}>Tạm khóa</option>
                        </select>
                        @error('trang_thai')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    @else
                        <div class="px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold text-emerald-700">
                            Hoạt động
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-2">
                <a href="{{ route('admin.tai-khoans.index') }}" class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition-colors">
                    Hủy Bỏ
                </a>
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary-container text-white text-xs font-bold hover:bg-black shadow-md transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Tạo Tài Khoản</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('.material-symbols-outlined');
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                if (icon) icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                if (icon) icon.textContent = 'visibility';
            }
        });
    });
</script>
@endpush
