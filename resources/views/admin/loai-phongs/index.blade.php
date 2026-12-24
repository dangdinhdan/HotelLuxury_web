@extends('layouts.admin')

@section('title', 'Quản Lý Loại Phòng')
@section('page_title', 'Quản Lý Loại Phòng')

@section('content')
<div class="flex flex-col w-full gap-space-lg">
    <!-- Header & Primary Action (UC6) -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md bg-surface-container-lowest p-space-lg rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col gap-space-xs">
            <div class="flex items-center gap-space-sm">
                <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-bold">Danh Mục Lưu Trú</span>
                <span class="text-outline">•</span>
                <span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">UC6 Catalog</span>
            </div>
            <h1 class="font-headline-lg text-2xl text-on-surface font-bold tracking-tight">Quản Lý Loại Phòng</h1>
            <p class="font-body-md text-xs text-on-surface-variant">Thiết lập danh mục hạng phòng, đơn giá niêm yết, sức chứa tối đa và mô tả tiêu chuẩn</p>
        </div>
        @can('loai_phong.create')
        <a href="{{ route('admin.loai-phongs.create') }}" class="inline-flex items-center justify-center gap-space-sm px-4 py-2.5 rounded-xl bg-primary-container text-white hover:bg-black transition-all shadow-md font-label-lg text-xs font-bold shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Thêm Loại Phòng Mới</span>
        </a>
        @endcan
    </div>

   

    <!-- Search & Filter Bar -->
    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-gray-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-md">
        <div class="relative flex-1 min-w-0">
            <span class="material-symbols-outlined text-[18px] text-outline absolute left-3 top-1/2 -translate-y-1/2">search</span>
            <input class="w-full h-10 pl-9 pr-4 rounded-xl bg-surface-container-low text-on-surface placeholder:text-outline text-xs focus:outline-none focus:bg-surface-container transition-colors" id="search-room-type" placeholder="Tìm kiếm theo tên loại phòng (VD: Deluxe, Suite, Penthouse)..." type="text">
        </div>
        <div class="flex items-center gap-space-sm">
            <div class="flex items-center gap-space-xs bg-surface-container-low rounded-xl px-space-sm h-10">
                <span class="material-symbols-outlined text-[16px] text-on-surface-variant">sell</span>
                <select class="bg-transparent text-on-surface text-xs font-semibold focus:outline-none pr-2 cursor-pointer" id="filter-price">
                    <option value="all">Tất cả mức giá</option>
                    <option value="under-3">Dưới 3.000.000đ</option>
                    <option value="3-6">3.000.000đ – 6.000.000đ</option>
                    <option value="over-6">Trên 6.000.000đ</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Room Types Data Table -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant uppercase tracking-wider font-bold">
                        <th class="py-3 px-4">Tên Loại Phòng</th>
                        <th class="py-3 px-4">Đơn Giá Mặc Định / Đêm</th>
                        <th class="py-3 px-4">Sức Chứa Tối Đa</th>
                        <th class="py-3 px-4">Mô Tả Tiêu Chuẩn</th>
                        <th class="py-3 px-4 text-center">Số Lượng Buồng</th>
                        <th class="py-3 px-4 text-right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="room-types-tbody">
                    @forelse($loaiPhongs as $lp)
                    <tr class="room-type-row hover:bg-surface-container-low/60 transition-colors" 
                        data-name="{{ strtolower($lp->ten_loai_phong) }}" 
                        data-price="{{ (int)$lp->gia_mac_dinh }}">
                        <td class="py-3.5 px-4 font-bold text-sm text-on-surface">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-secondary"></span>
                                <span>{{ $lp->ten_loai_phong }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-headline font-bold text-sm text-secondary">{{ number_format($lp->gia_mac_dinh, 0, ',', '.') }}đ</span>
                            <span class="text-[11px] text-on-surface-variant">/ đêm</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 font-semibold text-on-surface">
                                <span class="material-symbols-outlined text-[16px] text-outline">group</span>
                                {{ $lp->so_nguoi_toi_da }} Người lớn
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <p class="text-on-surface-variant line-clamp-2 max-w-md text-[11px] leading-relaxed">
                                {{ $lp->mo_ta ?: 'Chưa có mô tả chi tiết cho loại phòng này.' }}
                            </p>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg bg-surface-container font-bold text-[11px] text-on-surface">
                                {{ $lp->phongs_count }} phòng
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                @can('loai_phong.update')
                                <a href="{{ route('admin.loai-phongs.edit', $lp->id) }}"
                                   class="btn-edit p-1.5 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container transition-colors"
                                   title="Chỉnh sửa">
                                    <span class="material-symbols-outlined text-[16px]">edit</span>
                                </a>
                                @endcan
                                @can('loai_phong.delete')
                                <form action="{{ route('admin.loai-phongs.destroy', $lp->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa loại phòng này?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-1.5 rounded-lg bg-error-container/60 text-on-error-container hover:bg-error-container transition-colors cursor-pointer" title="Xóa hạng phòng" type="submit">
                                        <span class="material-symbols-outlined text-[16px]">delete</span>
                                    </button>
                                </form>
                                @endcan
                                @if(!auth()->user()->hasAnyPermission(['loai_phong.update', 'loai_phong.delete']))
                                    <span class="text-[10px] text-outline italic">Chỉ xem</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-outline">Chưa có loại phòng nào trong hệ thống.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div class="hidden py-8 px-4 text-center flex-col items-center gap-2" id="empty-state">
            <span class="material-symbols-outlined text-[32px] text-outline">search_off</span>
            <p class="font-bold text-sm text-on-surface">Không tìm thấy hạng phòng phù hợp</p>
            <p class="text-xs text-on-surface-variant">Vui lòng thử lại với từ khóa hoặc bộ lọc khác.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        // Filter search
        const searchInput = document.getElementById('search-room-type');
        const priceSelect = document.getElementById('filter-price');
        const rows = document.querySelectorAll('.room-type-row');
        const emptyState = document.getElementById('empty-state');

        function filterRows() {
            const query = (searchInput.value || '').toLowerCase().trim();
            const priceVal = priceSelect.value;
            let visibleCount = 0;

            rows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                const price = parseInt(row.getAttribute('data-price') || '0', 10);

                const matchesSearch = !query || name.includes(query);
                let matchesPrice = true;
                if (priceVal === 'under-3') matchesPrice = price < 3000000;
                else if (priceVal === '3-6') matchesPrice = price >= 3000000 && price <= 6000000;
                else if (priceVal === 'over-6') matchesPrice = price > 6000000;

                if (matchesSearch && matchesPrice) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
                emptyState.classList.add('flex');
            } else {
                emptyState.classList.add('hidden');
                emptyState.classList.remove('flex');
            }
        }

        if (searchInput) searchInput.addEventListener('input', filterRows);
        if (priceSelect) priceSelect.addEventListener('change', filterRows);
    })();
</script>
@endpush
