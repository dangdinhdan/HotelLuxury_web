@extends('layouts.admin')

@section('title', 'Quản Lý Buồng Phòng')
@section('page_title', 'Quản Lý Sơ Đồ Buồng Phòng')

@section('content')
<div class="flex flex-col w-full gap-space-lg">
    <!-- Header & Action Bar -->
    <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md bg-surface-container-lowest p-space-lg rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col gap-space-xs">
            <div class="flex items-center gap-space-xs">
                <span class="inline-flex w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
                <span class="text-[11px] uppercase tracking-wider text-secondary font-bold">Hạ Tầng Lưu Trú • UC5 Sơ Đồ Buồng Phòng</span>
            </div>
            <h1 class="font-headline text-2xl text-on-surface font-bold tracking-tight">
                Quản Lý Sơ Đồ Buồng Phòng
            </h1>
            <p class="text-xs text-on-surface-variant flex items-center gap-1.5">
                <span>Theo dõi trực quan buồng phòng theo phân tầng tòa nhà, cập nhật trạng thái dọn dẹp và giá niêm yết</span>
            </p>
        </div>

        <div class="flex items-center gap-2">
            @can('phong.create')
            <a href="{{ route('admin.phongs.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-primary-container text-white hover:bg-black transition-all text-xs font-bold shadow-md">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span>Thêm Phòng Mới</span>
            </a>
            @endcan
        </div>
    </section>

    <!-- Status Filter Pills & Search Cockpit -->
    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5" id="status-filter-pills">
            <button class="filter-pill active px-3.5 py-1.5 rounded-full bg-primary-container text-white text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer shadow-sm" data-status="all" type="button">
                <span>Tất cả ({{ $metrics['total'] }})</span>
            </button>
            <button class="filter-pill px-3.5 py-1.5 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer" data-status="trong" type="button">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>Sẵn sàng ({{ $metrics['trong'] }})</span>
            </button>
            <button class="filter-pill px-3.5 py-1.5 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer" data-status="dang_o" type="button">
                <span class="w-2 h-2 rounded-full bg-primary-container"></span>
                <span>Đang có khách ({{ $metrics['dang_o'] }})</span>
            </button>
            <button class="filter-pill px-3.5 py-1.5 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer" data-status="dang_don" type="button">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <span>Đang dọn ({{ $metrics['dang_don'] }})</span>
            </button>
            <button class="filter-pill px-3.5 py-1.5 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer" data-status="bao_tri" type="button">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                <span>Bảo trì ({{ $metrics['bao_tri'] }})</span>
            </button>
        </div>

        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2">
            <div class="relative flex-1 sm:w-56">
                <span class="material-symbols-outlined text-[18px] text-outline absolute left-3 top-1/2 -translate-y-1/2">search</span>
                <input class="w-full h-10 pl-9 pr-3 rounded-xl bg-surface-container-low text-xs text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container transition-colors" id="room-search-input" placeholder="Tìm số phòng (VD: 101)..." type="text"/>
            </div>
            <select class="h-10 px-3 rounded-xl bg-surface-container-low text-xs font-semibold text-on-surface focus:outline-none cursor-pointer" id="floor-filter">
                <option value="all">Tất cả các tầng</option>
                @foreach($phongsByFloor->keys() as $floor)
                <option value="{{ $floor }}">Tầng {{ str_pad($floor, 2, '0', STR_PAD_LEFT) }}</option>
                @endforeach
            </select>
            <select class="h-10 px-3 rounded-xl bg-surface-container-low text-xs font-semibold text-on-surface focus:outline-none cursor-pointer" id="type-filter">
                <option value="all">Tất cả loại phòng</option>
                @foreach($loaiPhongs as $lp)
                <option value="{{ $lp->id }}">{{ $lp->ten_loai_phong }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Floors & Rooms Container -->
    <div class="flex flex-col gap-6" id="floors-container">
        @forelse($phongsByFloor as $tang => $floorRooms)
        <section class="floor-section flex flex-col gap-3" data-floor="{{ $tang }}">
            <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg bg-primary-container text-white text-xs font-bold">TẦNG {{ str_pad($tang, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2 class="font-headline font-bold text-base text-on-surface">
                        @if($tang == 1) Khu Vườn Sinh Thái (Garden Suites)
                        @elseif($tang == 2) Hạng Sang Ocean Front (Ocean Suites)
                        @elseif($tang == 3) Khu Vực Gia Đình & Executive
                        @elseif($tang == 4) Signature Penthouse VIP
                        @else Tầng Lưu Trú {{ $tang }}
                        @endif
                    </h2>
                </div>
                <span class="text-xs text-on-surface-variant font-medium">
                    {{ $floorRooms->count() }} Buồng • <span class="text-emerald-600 font-bold">{{ $floorRooms->where('trang_thai', 'trong')->count() }} Sẵn sàng</span>
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($floorRooms as $p)
                <div class="room-card bg-surface-container-lowest rounded-xl p-4 shadow-sm border border-gray-100 hover:border-secondary/40 transition-all flex flex-col justify-between gap-3"
                     data-room="{{ $p->so_phong }}"
                     data-status="{{ $p->trang_thai }}"
                     data-type="{{ $p->loai_phong_id }}"
                     data-floor="{{ $tang }}">

                    <div class="flex items-start justify-between">
                        <div class="flex flex-col">
                            <span class="font-headline text-2xl font-bold text-on-surface tracking-tight">{{ $p->so_phong }}</span>
                            <span class="text-xs text-on-surface-variant font-semibold truncate">{{ $p->loaiPhong ? $p->loaiPhong->ten_loai_phong : 'Chưa phân loại' }}</span>
                        </div>

                        <!-- Status Badge -->
                        @if($p->trang_thai === 'trong')
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] uppercase font-bold">Sẵn sàng</span>
                        @elseif($p->trang_thai === 'dang_o')
                            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-[10px] uppercase font-bold">Đang ở</span>
                        @elseif($p->trang_thai === 'dang_don')
                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] uppercase font-bold">Đang dọn</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 text-[10px] uppercase font-bold">Bảo trì</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 text-on-surface-variant text-[11px] font-medium">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">square_foot</span> {{ $p->dien_tich ?? 40 }}m²</span>
                        <span>•</span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">group</span> {{ $p->suc_chua_toi_da }} khách</span>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-outline font-semibold">Giá niêm yết</span>
                            <span class="font-headline font-bold text-sm text-on-surface">{{ number_format($p->gia_moi_dem, 0, ',', '.') }}đ <span class="text-[10px] text-outline font-normal">/đêm</span></span>
                        </div>
                        <div class="flex items-center gap-1">
                            @can('phong.update_status')
                            <!-- Đổi nhanh trạng thái -->
                            <form action="{{ route('admin.phongs.update-status', $p->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <select name="trang_thai" onchange="this.form.submit()" class="text-[10px] h-7 px-1 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 font-semibold focus:outline-none cursor-pointer">
                                    <option value="trong" {{ $p->trang_thai === 'trong' ? 'selected' : '' }}>Sẵn sàng</option>
                                    <option value="dang_o" {{ $p->trang_thai === 'dang_o' ? 'selected' : '' }}>Có khách</option>
                                    <option value="dang_don" {{ $p->trang_thai === 'dang_don' ? 'selected' : '' }}>Đang dọn</option>
                                    <option value="bao_tri" {{ $p->trang_thai === 'bao_tri' ? 'selected' : '' }}>Bảo trì</option>
                                </select>
                            </form>
                            @endcan

                            @can('phong.update')
                            <a href="{{ route('admin.phongs.edit', $p->id) }}" class="p-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" title="Xem / Sửa">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                            </a>
                            @endcan

                            @can('phong.delete')
                            <form action="{{ route('admin.phongs.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Chuyển buồng phòng {{ $p->so_phong }} vào thùng rác?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="p-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors cursor-pointer" title="Xóa" type="submit">
                                    <span class="material-symbols-outlined text-[16px]">delete</span>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @empty
        <div class="py-8 text-center text-outline bg-surface-container-lowest rounded-xl border border-gray-100">
            Chưa có buồng phòng nào được tạo trong hệ thống.
        </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        // Filter pills & search
        const pills = document.querySelectorAll('.filter-pill');
        const searchInput = document.getElementById('room-search-input');
        const floorFilter = document.getElementById('floor-filter');
        const typeFilter = document.getElementById('type-filter');
        const roomCards = document.querySelectorAll('.room-card');
        const floorSections = document.querySelectorAll('.floor-section');

        let currentStatus = 'all';

        pills.forEach(pill => {
            pill.addEventListener('click', function () {
                pills.forEach(p => {
                    p.classList.remove('active', 'bg-primary-container', 'text-white', 'shadow-sm');
                    p.classList.add('bg-gray-100', 'text-gray-600');
                });
                this.classList.add('active', 'bg-primary-container', 'text-white', 'shadow-sm');
                this.classList.remove('bg-gray-100', 'text-gray-600');
                currentStatus = this.getAttribute('data-status');
                applyFilters();
            });
        });

        function applyFilters() {
            const query = (searchInput.value || '').toLowerCase().trim();
            const floorVal = floorFilter.value;
            const typeVal = typeFilter.value;

            roomCards.forEach(card => {
                const roomNo = (card.getAttribute('data-room') || '').toLowerCase();
                const status = card.getAttribute('data-status') || '';
                const type = card.getAttribute('data-type') || '';
                const floor = card.getAttribute('data-floor') || '';

                const matchesSearch = !query || roomNo.includes(query);
                const matchesStatus = currentStatus === 'all' || status === currentStatus;
                const matchesFloor = floorVal === 'all' || floor === floorVal;
                const matchesType = typeVal === 'all' || type === typeVal;

                if (matchesSearch && matchesStatus && matchesFloor && matchesType) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });

            floorSections.forEach(sec => {
                const visible = sec.querySelectorAll('.room-card:not(.hidden)').length;
                if (visible === 0) {
                    sec.classList.add('hidden');
                } else {
                    sec.classList.remove('hidden');
                }
            });
        }

        if (searchInput) searchInput.addEventListener('input', applyFilters);
        if (floorFilter) floorFilter.addEventListener('change', applyFilters);
        if (typeFilter) typeFilter.addEventListener('change', applyFilters);
    })();
</script>
@endpush
