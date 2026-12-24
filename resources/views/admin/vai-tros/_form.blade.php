@php
    $isEdit = isset($vaiTro);
    $isSuperAdmin = $isEdit && (int) $vaiTro->id === 1;
    $defaultSelectedIds = $isEdit ? $vaiTro->quyens->pluck('id')->map(fn ($id) => (int) $id)->toArray() : [];
    $selectedPermissionIds = collect(old('quyen_ids', $defaultSelectedIds))->map(fn ($id) => (int) $id)->toArray();
@endphp

<div>
    <label class="block text-xs font-bold text-on-surface uppercase mb-1.5">
        Tên Vai Trò <span class="text-rose-600">*</span>
    </label>
    <input type="text" name="ten_vai_tro" value="{{ old('ten_vai_tro', $vaiTro->ten_vai_tro ?? '') }}" required
        class="w-full h-11 px-3.5 bg-surface-container-low border border-gray-200 rounded-xl text-xs font-semibold text-on-surface focus:ring-2 focus:ring-secondary/40 focus:outline-none"
        placeholder="VD: Kế toán, Quản lý buồng phòng, Giám sát...">
    @error('ten_vai_tro')
        <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
    @enderror
</div>

@if($isSuperAdmin)
<div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px]">lock</span>
    <span>Vai trò <strong>Quản trị viên (Admin)</strong> mặc định luôn sở hữu toàn bộ quyền hạn để đảm bảo an toàn hệ thống.</span>
</div>
@endif

<div>
    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
        <span class="text-xs font-bold text-on-surface uppercase">Ma Trận Quyền Hạn Chi Tiết</span>
        @if(!$isSuperAdmin)
        <div class="flex items-center gap-2">
            <button type="button" onclick="toggleAllPermissions(true)" class="px-2.5 py-1 rounded-lg bg-surface-container text-on-surface text-[11px] font-bold hover:bg-surface-container-highest cursor-pointer">Chọn tất cả</button>
            <button type="button" onclick="toggleAllPermissions(false)" class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 text-[11px] font-bold hover:bg-gray-200 cursor-pointer">Bỏ chọn hết</button>
        </div>
        @endif
    </div>

    @error('quyen_ids')
        <p class="mb-2 text-[11px] text-rose-600">{{ $message }}</p>
    @enderror
    @error('quyen_ids.*')
        <p class="mb-2 text-[11px] text-rose-600">{{ $message }}</p>
    @enderror

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($quyenGroups as $nhom => $quyens)
        <div class="p-4 rounded-xl bg-surface-container-low/60 border border-gray-100 flex flex-col gap-2.5 permission-group-card">
            <div class="flex items-center justify-between border-b border-gray-200/70 pb-2">
                <span class="text-xs font-bold text-primary-container uppercase tracking-wide">{{ $nhom }}</span>
                @if(!$isSuperAdmin)
                <button type="button" onclick="toggleGroupPermissions(this)" class="text-[11px] font-bold text-secondary hover:underline cursor-pointer">Chọn nhóm</button>
                @endif
            </div>
            <div class="flex flex-col gap-2">
                @foreach($quyens as $q)
                <label class="flex items-start gap-2.5 cursor-pointer group">
                    <input type="checkbox" name="quyen_ids[]" value="{{ $q->id }}"
                        class="permission-checkbox mt-0.5 rounded border-gray-300 text-primary-container focus:ring-secondary"
                        {{ ($isSuperAdmin || in_array((int) $q->id, $selectedPermissionIds, true)) ? 'checked' : '' }}
                        {{ $isSuperAdmin ? 'disabled' : '' }}>
                    <div class="flex flex-col">
                        <span class="text-xs font-semibold text-on-surface group-hover:text-secondary transition-colors">{{ $q->ten_quyen }}</span>
                        <span class="text-[10px] font-mono text-outline">{{ $q->ma_quyen }}</span>
                    </div>
                </label>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
    <a href="{{ route('admin.vai-tros.index') }}" class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-700 text-xs font-semibold hover:bg-gray-200 transition-colors">
        Hủy bỏ
    </a>
    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary-container text-white text-xs font-bold hover:bg-black shadow-md cursor-pointer">
        <span class="material-symbols-outlined text-[18px]">save</span>
        <span>{{ $isEdit ? 'Cập Nhật Vai Trò & Quyền' : 'Lưu Vai Trò & Quyền' }}</span>
    </button>
</div>

@push('scripts')
<script>
    function toggleAllPermissions(checked) {
        document.querySelectorAll('.permission-checkbox:not(:disabled)').forEach(cb => {
            cb.checked = checked;
        });
    }

    function toggleGroupPermissions(btn) {
        const card = btn.closest('.permission-group-card');
        const boxes = card.querySelectorAll('.permission-checkbox:not(:disabled)');
        if (!boxes.length) return;
        const allChecked = Array.from(boxes).every(cb => cb.checked);
        boxes.forEach(cb => cb.checked = !allChecked);
    }
</script>
@endpush
