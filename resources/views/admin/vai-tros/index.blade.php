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
        <button type="button" onclick="openCreateRoleModal()" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-primary-container text-white text-xs font-bold shadow-md hover:bg-black transition-all cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Thêm Vai Trò Mới</span>
        </button>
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
                                <button type="button"
                                    onclick='openEditRoleModal(@json(["id" => $vt->id, "ten_vai_tro" => $vt->ten_vai_tro, "quyen_ids" => $assignedIds]))'
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container font-semibold text-xs transition-colors cursor-pointer"
                                    title="Chỉnh sửa & phân quyền">
                                    <span class="material-symbols-outlined text-[16px]">tune</span>
                                    <span>Phân Quyền</span>
                                </button>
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

<!-- Modal Create / Edit Role with Permission Matrix -->
<div id="modal-vaitro" class="hidden fixed inset-0 z-[100] bg-primary-container/70 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-surface-container-lowest rounded-2xl max-w-4xl w-full shadow-2xl overflow-hidden my-auto max-h-[90vh] flex flex-col">
        <div class="h-1.5 w-full bg-gradient-to-r from-secondary-container via-secondary to-primary-container"></div>

        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 id="modal-vaitro-title" class="font-headline-md text-lg font-bold text-on-surface">Tạo Vai Trò &amp; Phân Quyền</h3>
                <p class="text-xs text-on-surface-variant">Đặt tên vai trò và chọn các quyền hạn được phép thao tác trong hệ thống</p>
            </div>
            <button type="button" onclick="closeRoleModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-outline hover:bg-surface-container hover:text-on-surface cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="form-vaitro" method="POST" class="flex-1 overflow-y-auto p-6 space-y-5">
            @csrf
            <div id="vaitro-method-container"></div>

            <div>
                <label class="block text-xs font-bold text-on-surface uppercase mb-1.5">Tên Vai Trò <span class="text-rose-600">*</span></label>
                <input type="text" id="input-ten-vai-tro" name="ten_vai_tro" required class="w-full h-11 px-3.5 bg-surface-container-low border border-gray-200 rounded-xl text-xs font-semibold text-on-surface focus:ring-2 focus:ring-secondary/40 focus:outline-none" placeholder="VD: Kế toán, Quản lý buồng phòng, Giám sát...">
            </div>

            <div id="superadmin-lock-notice" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">lock</span>
                <span>Vai trò <strong>Quản trị viên (Admin)</strong> mặc định luôn sở hữu toàn bộ quyền hạn để đảm bảo an toàn hệ thống.</span>
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-bold text-on-surface uppercase">Ma Trận Quyền Hạn Chi Tiết</span>
                    <div class="flex items-center gap-2" id="bulk-permission-actions">
                        <button type="button" onclick="toggleAllPermissions(true)" class="px-2.5 py-1 rounded-lg bg-surface-container text-on-surface text-[11px] font-bold hover:bg-surface-container-highest cursor-pointer">Chọn tất cả</button>
                        <button type="button" onclick="toggleAllPermissions(false)" class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 text-[11px] font-bold hover:bg-gray-200 cursor-pointer">Bỏ chọn hết</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($quyenGroups as $nhom => $quyens)
                    <div class="p-4 rounded-xl bg-surface-container-low/60 border border-gray-100 flex flex-col gap-2.5 permission-group-card">
                        <div class="flex items-center justify-between border-b border-gray-200/70 pb-2">
                            <span class="text-xs font-bold text-primary-container uppercase tracking-wide">{{ $nhom }}</span>
                            <button type="button" onclick="toggleGroupPermissions(this)" class="text-[11px] font-bold text-secondary hover:underline cursor-pointer">Chọn nhóm</button>
                        </div>
                        <div class="flex flex-col gap-2">
                            @foreach($quyens as $q)
                            <label class="flex items-start gap-2.5 cursor-pointer group">
                                <input type="checkbox" name="quyen_ids[]" value="{{ $q->id }}" class="permission-checkbox mt-0.5 rounded border-gray-300 text-primary-container focus:ring-secondary">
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
                <button type="button" onclick="closeRoleModal()" class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-700 text-xs font-semibold hover:bg-gray-200 cursor-pointer">Hủy bỏ</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary-container text-white text-xs font-bold hover:bg-black shadow-md cursor-pointer">Lưu Vai Trò &amp; Quyền</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const roleModal = document.getElementById('modal-vaitro');
    const roleForm = document.getElementById('form-vaitro');
    const roleTitle = document.getElementById('modal-vaitro-title');
    const methodContainer = document.getElementById('vaitro-method-container');
    const nameInput = document.getElementById('input-ten-vai-tro');
    const superAdminNotice = document.getElementById('superadmin-lock-notice');
    const bulkActions = document.getElementById('bulk-permission-actions');

    function setCheckboxesState(selectedIds, locked) {
        document.querySelectorAll('.permission-checkbox').forEach(cb => {
            const id = parseInt(cb.value, 10);
            cb.checked = locked ? true : selectedIds.includes(id);
            cb.disabled = locked;
        });
        superAdminNotice.classList.toggle('hidden', !locked);
        bulkActions.classList.toggle('hidden', locked);
    }

    function openCreateRoleModal() {
        roleTitle.textContent = 'Tạo Vai Trò & Phân Quyền Mới';
        roleForm.action = "{{ route('admin.vai-tros.store') }}";
        methodContainer.innerHTML = '';
        nameInput.value = '';
        setCheckboxesState([], false);
        roleModal.classList.remove('hidden');
    }

    function openEditRoleModal(role) {
        roleTitle.textContent = 'Cập Nhật Vai Trò: ' + role.ten_vai_tro;
        roleForm.action = "{{ url('admin/vai-tros') }}/" + role.id;
        methodContainer.innerHTML = '@method("PUT")';
        nameInput.value = role.ten_vai_tro || '';
        setCheckboxesState(role.quyen_ids || [], parseInt(role.id, 10) === 1);
        roleModal.classList.remove('hidden');
    }

    function closeRoleModal() {
        roleModal.classList.add('hidden');
    }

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
@endsection
