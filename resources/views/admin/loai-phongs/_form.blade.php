@php
    $isEdit = isset($loaiPhong);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
    <div class="flex flex-col gap-space-xs">
        <label class="font-bold text-gray-700">Tên loại phòng <span class="text-error">*</span></label>
        <input name="ten_loai_phong" value="{{ old('ten_loai_phong', $loaiPhong->ten_loai_phong ?? '') }}" required
            class="w-full h-11 px-space-md rounded-xl bg-surface-container-low text-on-surface placeholder:text-outline font-body-md text-xs focus:outline-none focus:bg-surface-container transition-colors"
            placeholder="VD: Deluxe King Garden" type="text">
        @error('ten_loai_phong')
            <p class="text-[11px] text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-space-xs">
        <label class="font-bold text-gray-700">Đơn giá mặc định / đêm (VNĐ) <span class="text-error">*</span></label>
        <input name="gia_mac_dinh" value="{{ old('gia_mac_dinh', isset($loaiPhong) ? (int) $loaiPhong->gia_mac_dinh : '') }}" required
            class="w-full h-11 px-space-md rounded-xl bg-surface-container-low text-on-surface placeholder:text-outline font-body-md text-xs font-semibold focus:outline-none focus:bg-surface-container transition-colors"
            placeholder="1850000" type="number" min="0" step="10000">
        @error('gia_mac_dinh')
            <p class="text-[11px] text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="flex flex-col gap-space-xs">
    <label class="font-bold text-gray-700">Sức chứa người lớn tối đa <span class="text-error">*</span></label>
    @php
        $selectedCapacity = (int) old('so_nguoi_toi_da', $loaiPhong->so_nguoi_toi_da ?? 2);
    @endphp
    <select name="so_nguoi_toi_da" required
        class="w-full h-11 px-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-xs focus:outline-none focus:bg-surface-container transition-colors cursor-pointer">
        @for($i = 1; $i <= 6; $i++)
            <option value="{{ $i }}" {{ $selectedCapacity === $i ? 'selected' : '' }}>{{ $i }} Người lớn</option>
        @endfor
    </select>
    @error('so_nguoi_toi_da')
        <p class="text-[11px] text-rose-600">{{ $message }}</p>
    @enderror
</div>

<div class="flex flex-col gap-space-xs">
    <label class="font-bold text-gray-700">Mô tả tiêu chuẩn</label>
    <textarea name="mo_ta" rows="4"
        class="w-full p-space-md rounded-xl bg-surface-container-low text-on-surface placeholder:text-outline font-body-md text-xs focus:outline-none focus:bg-surface-container transition-colors resize-none leading-relaxed"
        placeholder="Nhập mô tả ngắn gọn về không gian, tầm nhìn và phong cách kiến trúc đặc trưng của hạng phòng...">{{ old('mo_ta', $loaiPhong->mo_ta ?? '') }}</textarea>
    @error('mo_ta')
        <p class="text-[11px] text-rose-600">{{ $message }}</p>
    @enderror
</div>

<div class="pt-4 border-t border-outline-variant/30 flex items-center justify-end gap-space-sm">
    <a href="{{ route('admin.loai-phongs.index') }}"
        class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container transition-colors font-bold text-xs whitespace-nowrap">
        Hủy bỏ
    </a>
    <button type="submit"
        class="inline-flex items-center gap-1.5 px-space-lg py-2.5 rounded-xl bg-secondary text-on-secondary hover:bg-on-secondary-fixed-variant transition-all shadow-md font-bold text-xs cursor-pointer">
        <span class="material-symbols-outlined text-[18px]">save</span>
        <span>{{ $isEdit ? 'Cập Nhật Loại Phòng' : 'Lưu Loại Phòng' }}</span>
    </button>
</div>
