@php
    $isEdit = isset($phong);
    $firstLoaiPhong = $loaiPhongs->first();
    $selectedTang = (int) old('tang', $phong->tang ?? 3);
    $selectedLoaiPhongId = (int) old('loai_phong_id', $phong->loai_phong_id ?? ($firstLoaiPhong->id ?? 0));
    $defaultPrice = $isEdit ? (int) $phong->gia_moi_dem : (int) ($firstLoaiPhong->gia_mac_dinh ?? 0);
    $defaultCapacity = $isEdit ? (int) $phong->suc_chua_toi_da : (int) ($firstLoaiPhong->so_nguoi_toi_da ?? 2);
    $selectedCapacity = (int) old('suc_chua_toi_da', $defaultCapacity);
    $selectedStatus = old('trang_thai', $phong->trang_thai ?? 'trong');
    $existingImages = $isEdit ? $phong->hinhAnhs : collect();
    $oldDeletedIds = collect(old('deleted_image_ids', []))->map(fn ($id) => (int) $id)->values()->toArray();
@endphp

<!-- Section 1: Thông tin định danh buồng phòng -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col gap-space-md">
    <div class="flex items-center justify-between pb-space-xs">
        <div class="flex items-center gap-space-xs">
            <span class="w-1.5 h-3.5 rounded-full bg-secondary"></span>
            <span class="font-label-lg text-xs uppercase tracking-wider text-on-surface font-bold">1. Định Danh &amp; Vị Trí Tòa Nhà</span>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
        <!-- Mã phòng -->
        <div class="md:col-span-3 flex flex-col gap-1.5">
            <label class="font-label-md text-on-surface flex items-center gap-1 font-semibold">
                <span>Số Phòng / Mã Phòng</span>
                <span class="text-error font-bold">*</span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-space-sm text-outline text-[18px]">pin</span>
                <input id="input-so-phong" name="so_phong" value="{{ old('so_phong', $phong->so_phong ?? '') }}"
                    class="w-full h-11 pl-9 pr-space-md rounded-lg bg-surface-container-lowest text-on-surface font-headline-sm text-base font-bold tracking-wider focus:outline-none focus:ring-2 focus:ring-secondary/40 shadow-sm"
                    placeholder="VD: 105, 305" required type="text">
            </div>
            @error('so_phong')
                <span class="text-[11px] text-rose-600">{{ $message }}</span>
            @else
                <span class="font-label-sm text-[10px] text-outline">Định danh buồng phòng duy nhất</span>
            @enderror
        </div>

        <!-- Tầng lầu -->
        <div class="md:col-span-4 flex flex-col gap-1.5">
            <label class="font-label-md text-on-surface flex items-center gap-1 font-semibold">
                <span>Tầng Lầu • Khu Vực</span>
                <span class="text-error font-bold">*</span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-space-sm text-outline text-[18px]">layers</span>
                <select id="input-tang" name="tang"
                    class="w-full h-11 pl-9 pr-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-xs focus:outline-none focus:ring-2 focus:ring-secondary/40 shadow-sm cursor-pointer">
                    <option value="1" {{ $selectedTang === 1 ? 'selected' : '' }}>Tầng 01 • Khu Vườn Sinh Thái</option>
                    <option value="2" {{ $selectedTang === 2 ? 'selected' : '' }}>Tầng 02 • Hạng Sang Ocean Front</option>
                    <option value="3" {{ $selectedTang === 3 ? 'selected' : '' }}>Tầng 03 • Gia Đình &amp; Executive Suite</option>
                    <option value="4" {{ $selectedTang === 4 ? 'selected' : '' }}>Tầng 04 • Signature Penthouse VIP</option>
                    <option value="5" {{ $selectedTang === 5 ? 'selected' : '' }}>Tầng 05 • Sky Lounge</option>
                </select>
            </div>
            @error('tang')
                <span class="text-[11px] text-rose-600">{{ $message }}</span>
            @else
                <span class="font-label-sm text-[10px] text-outline">Khu vực phân tầng buồng phòng</span>
            @enderror
        </div>

        <!-- Loại phòng liên kết (UC6 Catalog) -->
        <div class="md:col-span-5 flex flex-col gap-1.5">
            <label class="font-label-md text-on-surface flex items-center gap-1 font-semibold">
                <span>Hạng Phòng Liên Kết (UC6 Catalog)</span>
                <span class="text-error font-bold">*</span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-space-sm text-outline text-[18px]">category</span>
                <select id="input-loai-phong-id" name="loai_phong_id" onchange="onLoaiPhongChange(this)"
                    class="w-full h-11 pl-9 pr-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-xs focus:outline-none focus:ring-2 focus:ring-secondary/40 shadow-sm cursor-pointer">
                    @foreach($loaiPhongs as $lp)
                    <option value="{{ $lp->id }}"
                        data-price="{{ (int) $lp->gia_mac_dinh }}"
                        data-capacity="{{ (int) $lp->so_nguoi_toi_da }}"
                        {{ $selectedLoaiPhongId === (int) $lp->id ? 'selected' : '' }}>
                        {{ $lp->ten_loai_phong }} ({{ number_format($lp->gia_mac_dinh, 0, ',', '.') }}đ)
                    </option>
                    @endforeach
                </select>
            </div>
            @error('loai_phong_id')
                <span class="text-[11px] text-rose-600">{{ $message }}</span>
            @else
                <span class="font-label-sm text-[10px] text-outline">Đồng bộ chính sách &amp; tiện ích theo hạng</span>
            @enderror
        </div>
    </div>
</div>

<!-- Section 2: Mức giá áp dụng & Tùy chọn cấu hình -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col gap-space-md">
    <div class="flex items-center justify-between pb-space-xs">
        <div class="flex items-center gap-space-xs">
            <span class="w-1.5 h-3.5 rounded-full bg-secondary"></span>
            <span class="font-label-lg text-xs uppercase tracking-wider text-on-surface font-bold">2. Biểu Giá &amp; Đặc Tính Buồng</span>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
        <!-- Giá niêm yết theo đêm -->
        <div class="md:col-span-5 flex flex-col gap-1.5">
            <label class="font-label-md text-on-surface flex items-center justify-between font-semibold">
                <span>Giá Niêm Yết Theo Đêm</span>
                <span class="font-label-sm text-[10px] text-outline">VND / Đêm</span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-space-sm text-secondary text-[18px]">payments</span>
                <input id="input-gia-moi-dem" name="gia_moi_dem" value="{{ old('gia_moi_dem', $defaultPrice) }}" required
                    class="w-full h-11 pl-9 pr-12 rounded-lg bg-surface-container-lowest text-on-surface font-headline font-bold text-sm tracking-tight focus:outline-none focus:ring-2 focus:ring-secondary/40 shadow-sm"
                    type="number" min="0" step="10000" placeholder="1850000">
                <span class="absolute right-space-sm text-outline font-label-sm text-[10px] font-bold">VNĐ</span>
            </div>
            @error('gia_moi_dem')
                <span class="text-[11px] text-rose-600">{{ $message }}</span>
            @else
                <span class="font-label-sm text-[10px] text-on-surface-variant">Đơn giá chuẩn theo đêm lưu trú</span>
            @enderror
        </div>

        <!-- Diện tích -->
        <div class="md:col-span-3 flex flex-col gap-1.5">
            <label class="font-label-md text-on-surface font-semibold">
                <span>Diện Tích (m²)</span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-space-sm text-outline text-[18px]">square_foot</span>
                <input id="input-dien-tich-phong" name="dien_tich" value="{{ old('dien_tich', $phong->dien_tich ?? '') }}"
                    class="w-full h-11 pl-9 pr-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-xs focus:outline-none focus:ring-2 focus:ring-secondary/40 shadow-sm"
                    type="number" step="0.1" placeholder="VD: 45">
            </div>
            @error('dien_tich')
                <span class="text-[11px] text-rose-600">{{ $message }}</span>
            @else
                <span class="font-label-sm text-[10px] text-outline">Diện tích sàn thực tế</span>
            @enderror
        </div>

        <!-- Sức chứa tiêu chuẩn -->
        <div class="md:col-span-4 flex flex-col gap-1.5">
            <label class="font-label-md text-on-surface font-semibold flex items-center justify-between">
                <span>Sức Chứa Tiêu Chuẩn</span>
                <span class="font-label-sm text-[10px] text-outline">Số người ở</span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-space-sm text-outline text-[18px]">person</span>
                <select id="input-suc-chua" name="suc_chua_toi_da"
                    class="w-full h-11 pl-9 pr-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-xs focus:outline-none focus:ring-2 focus:ring-secondary/40 shadow-sm cursor-pointer">
                    @foreach([1, 2, 3, 4, 5, 6] as $cap)
                        <option value="{{ $cap }}" {{ $selectedCapacity === $cap ? 'selected' : '' }}>{{ $cap }} Người lớn</option>
                    @endforeach
                </select>
            </div>
            @error('suc_chua_toi_da')
                <span class="text-[11px] text-rose-600">{{ $message }}</span>
            @else
                <span class="font-label-sm text-[10px] text-outline">Quy định số khách tối đa</span>
            @enderror
        </div>

        <!-- Mô tả chi tiết buồng phòng -->
        <div class="md:col-span-12 flex flex-col gap-1.5">
            <label class="font-label-md text-on-surface font-semibold flex items-center justify-between">
                <span>Mô Tả Chi Tiết Về Buồng Phòng</span>
                <span class="font-label-sm text-[10px] text-outline">Hiển thị khách đặt</span>
            </label>
            <textarea id="input-mo-ta-phong" name="mo_ta" rows="3"
                class="w-full p-space-sm rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-xs focus:outline-none focus:ring-2 focus:ring-secondary/40 shadow-sm resize-none"
                placeholder="Nhập mô tả cụ thể về diện tích, tầm nhìn, phong cách bày trí hoặc đặc điểm riêng của buồng phòng này...">{{ old('mo_ta', $phong->mo_ta ?? '') }}</textarea>
            @error('mo_ta')
                <span class="text-[11px] text-rose-600">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<!-- Section 3: Ảnh thực tế buồng phòng -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col gap-space-md">
    <div class="flex items-center justify-between pb-space-xs">
        <div class="flex items-center gap-space-xs">
            <span class="w-1.5 h-3.5 rounded-full bg-secondary"></span>
            <span class="font-label-lg text-xs uppercase tracking-wider text-on-surface font-bold">3. Ảnh Thực Tế Buồng Phòng</span>
        </div>
    </div>

    @if($isEdit)
    <div id="existing-images-section" class="flex flex-col gap-2">
        <div class="flex items-center justify-between">
            <span class="font-semibold text-on-surface">
                Ảnh đã thêm trước đó (<span id="existing-images-count">{{ $existingImages->count() }}/{{ $existingImages->count() }}</span>)
            </span>
            <span class="text-[10px] text-outline">Bấm nút xóa để đánh dấu xóa khi lưu</span>
        </div>
        <div id="existing-images-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 {{ $existingImages->isEmpty() ? 'hidden' : '' }}"></div>
        <div id="existing-images-empty" class="{{ $existingImages->isEmpty() ? '' : 'hidden' }} py-4 px-3 rounded-lg bg-surface-container-lowest border border-dashed border-gray-200 text-center text-[11px] text-outline">
            Buồng phòng này chưa có ảnh nào được lưu.
        </div>
        <div id="deleted-images-inputs"></div>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
        <div class="flex flex-col gap-1.5">
            <label class="font-semibold text-gray-700">Tải tệp ảnh chụp thực tế (Hỗ trợ nhiều ảnh)</label>
            <input id="input-hinh-anh-files" name="hinh_anh_files[]" type="file" multiple accept="image/*"
                class="w-full p-2 rounded-lg bg-surface-container-lowest text-xs text-gray-600 border border-dashed border-gray-300 cursor-pointer">
            @error('hinh_anh_files.*')
                <span class="text-[11px] text-rose-600">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex flex-col gap-1.5">
            <label class="font-semibold text-gray-700">Hoặc liên kết hình ảnh trực tuyến (URL)</label>
            <input id="input-online-url" name="hinh_anh_url" value="{{ old('hinh_anh_url') }}" type="url" placeholder="https://..."
                class="w-full h-11 px-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-xs focus:outline-none focus:ring-2 focus:ring-secondary/40 shadow-sm">
            @error('hinh_anh_url')
                <span class="text-[11px] text-rose-600">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Xem trước ảnh mới chọn từ máy -->
    <div id="new-images-preview-section" class="hidden flex-col gap-2">
        <div class="flex items-center justify-between">
            <span class="font-semibold text-on-surface">
                Ảnh mới chọn tải lên (<span id="new-images-count">0</span>)
            </span>
            <button id="btn-clear-new-images" type="button" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 cursor-pointer">
                Bỏ chọn tất cả
            </button>
        </div>
        <div id="new-images-preview-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3"></div>
    </div>
</div>

<!-- Section 4: Trạng thái buồng phòng -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col gap-space-md">
    <div class="flex items-center justify-between pb-space-xs">
        <div class="flex items-center gap-space-xs">
            <span class="w-1.5 h-3.5 rounded-full bg-secondary"></span>
            <span class="font-label-lg text-xs uppercase tracking-wider text-on-surface font-bold">4. Trạng Thái Vận Hành</span>
        </div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-space-sm">
        <label class="cursor-pointer">
            <input class="peer sr-only" name="trang_thai" type="radio" value="trong" {{ $selectedStatus === 'trong' ? 'checked' : '' }}>
            <div class="p-space-sm rounded-xl bg-surface-container-lowest peer-checked:bg-emerald-50 peer-checked:text-emerald-800 peer-checked:ring-2 peer-checked:ring-emerald-500 flex items-center gap-space-sm transition-all shadow-sm">
                <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                <div class="flex flex-col text-left">
                    <span class="font-label-md text-xs font-bold">SẴN SÀNG</span>
                    <span class="font-label-sm text-outline text-[10px]">Đón khách ngay</span>
                </div>
            </div>
        </label>

        <label class="cursor-pointer">
            <input class="peer sr-only" name="trang_thai" type="radio" value="dang_don" {{ $selectedStatus === 'dang_don' ? 'checked' : '' }}>
            <div class="p-space-sm rounded-xl bg-surface-container-lowest peer-checked:bg-amber-50 peer-checked:text-amber-800 peer-checked:ring-2 peer-checked:ring-amber-500 flex items-center gap-space-sm transition-all shadow-sm">
                <span class="material-symbols-outlined text-[20px] text-amber-600">cleaning_services</span>
                <div class="flex flex-col text-left">
                    <span class="font-label-md text-xs font-bold">ĐANG DỌN DẸP</span>
                    <span class="font-label-sm text-outline text-[10px]">Buồng đang xử lý</span>
                </div>
            </div>
        </label>

        <label class="cursor-pointer">
            <input class="peer sr-only" name="trang_thai" type="radio" value="bao_tri" {{ $selectedStatus === 'bao_tri' ? 'checked' : '' }}>
            <div class="p-space-sm rounded-xl bg-surface-container-lowest peer-checked:bg-rose-50 peer-checked:text-rose-800 peer-checked:ring-2 peer-checked:ring-rose-500 flex items-center gap-space-sm transition-all shadow-sm">
                <span class="material-symbols-outlined text-[20px] text-rose-600">construction</span>
                <div class="flex flex-col text-left">
                    <span class="font-label-md text-xs font-bold">ĐANG BẢO TRÌ</span>
                    <span class="font-label-sm text-outline text-[10px]">Tạm khóa bán</span>
                </div>
            </div>
        </label>

        <label class="cursor-pointer">
            <input class="peer sr-only" name="trang_thai" type="radio" value="dang_o" {{ $selectedStatus === 'dang_o' ? 'checked' : '' }}>
            <div class="p-space-sm rounded-xl bg-surface-container-lowest peer-checked:bg-blue-50 peer-checked:text-blue-800 peer-checked:ring-2 peer-checked:ring-blue-500 flex items-center gap-space-sm transition-all shadow-sm">
                <span class="material-symbols-outlined text-[20px] text-blue-600">person</span>
                <div class="flex flex-col text-left">
                    <span class="font-label-md text-xs font-bold">ĐANG CÓ KHÁCH</span>
                    <span class="font-label-sm text-outline text-[10px]">Đã lưu trú</span>
                </div>
            </div>
        </label>
    </div>
    @error('trang_thai')
        <span class="text-[11px] text-rose-600">{{ $message }}</span>
    @enderror
</div>

<!-- Footer -->
<div class="pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div class="flex items-center gap-space-xs text-outline font-label-sm text-[11px]">
        <span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span>
        <span>Dữ liệu buồng phòng sẽ được đồng bộ tức thì trên Aura Core PMS</span>
    </div>
    <div class="flex items-center justify-end gap-space-sm">
        <a href="{{ route('admin.phongs.index') }}"
            class="px-space-lg py-space-sm rounded-xl font-label-md text-xs font-semibold text-on-surface bg-gray-100 hover:bg-gray-200 transition-colors">
            Hủy Bỏ
        </a>
        <button type="submit"
            class="px-space-xl py-space-sm rounded-xl font-label-md text-xs font-bold text-on-secondary bg-secondary hover:bg-secondary/90 shadow-md flex items-center gap-space-xs transition-transform active:scale-95 cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">save</span>
            <span>{{ $isEdit ? 'Cập Nhật Buồng Phòng' : 'Lưu Thông Tin Phòng' }}</span>
        </button>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        window.onLoaiPhongChange = function (select) {
            const opt = select.options[select.selectedIndex];
            if (opt) {
                const price = opt.getAttribute('data-price');
                const cap = opt.getAttribute('data-capacity');
                if (price) document.getElementById('input-gia-moi-dem').value = price;
                if (cap) document.getElementById('input-suc-chua').value = cap;
            }
        };

        // Quản lý ảnh cũ (khi ở trang Edit)
        const existingImagesGrid = document.getElementById('existing-images-grid');
        const existingImagesEmpty = document.getElementById('existing-images-empty');
        const existingImagesCount = document.getElementById('existing-images-count');
        const deletedImagesInputs = document.getElementById('deleted-images-inputs');

        const currentExistingImages = @json($existingImages->values());
        const deletedImageIds = new Set(@json($oldDeletedIds));

        function syncDeletedImageInputs() {
            if (!deletedImagesInputs) return;
            deletedImagesInputs.innerHTML = '';
            deletedImageIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'deleted_image_ids[]';
                input.value = id;
                deletedImagesInputs.appendChild(input);
            });
        }

        function renderExistingImages() {
            if (!existingImagesGrid) return;
            existingImagesGrid.innerHTML = '';
            const activeCount = currentExistingImages.filter(img => !deletedImageIds.has(img.id)).length;
            if (existingImagesCount) {
                existingImagesCount.textContent = activeCount + '/' + currentExistingImages.length;
            }

            if (!currentExistingImages.length) {
                existingImagesGrid.classList.add('hidden');
                if (existingImagesEmpty) existingImagesEmpty.classList.remove('hidden');
                syncDeletedImageInputs();
                return;
            }

            existingImagesGrid.classList.remove('hidden');
            if (existingImagesEmpty) existingImagesEmpty.classList.add('hidden');

            currentExistingImages.forEach(img => {
                const isDeleted = deletedImageIds.has(img.id);
                const card = document.createElement('div');
                card.className = 'relative group rounded-lg overflow-hidden bg-surface-container-lowest border shadow-sm transition-all ' +
                    (isDeleted ? 'border-rose-300 ring-1 ring-rose-300' : 'border-gray-200');

                const imgEl = document.createElement('img');
                imgEl.src = img.url;
                imgEl.alt = 'Ảnh phòng';
                imgEl.className = 'w-full aspect-[4/3] object-cover transition-all ' +
                    (isDeleted ? 'opacity-35 grayscale' : '');
                card.appendChild(imgEl);

                if (img.is_primary && !isDeleted) {
                    const badge = document.createElement('span');
                    badge.className = 'absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-secondary text-white text-[9px] font-bold uppercase shadow';
                    badge.textContent = 'Ảnh chính';
                    card.appendChild(badge);
                }

                if (isDeleted) {
                    const overlay = document.createElement('div');
                    overlay.className = 'absolute inset-0 flex items-center justify-center pointer-events-none';
                    const tag = document.createElement('span');
                    tag.className = 'px-2 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-bold shadow';
                    tag.textContent = 'Sẽ xóa';
                    overlay.appendChild(tag);
                    card.appendChild(overlay);
                }

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = isDeleted
                    ? 'absolute top-1.5 right-1.5 px-2 py-1 rounded-md bg-amber-500 hover:bg-amber-600 text-white text-[10px] font-bold flex items-center gap-0.5 shadow cursor-pointer'
                    : 'absolute top-1.5 right-1.5 w-7 h-7 rounded-md bg-rose-600/90 hover:bg-rose-700 text-white flex items-center justify-center shadow cursor-pointer';
                btn.title = isDeleted ? 'Hoàn tác xóa ảnh' : 'Đánh dấu xóa ảnh';
                btn.innerHTML = isDeleted
                    ? '<span class="material-symbols-outlined text-[13px]">undo</span><span>Hoàn tác</span>'
                    : '<span class="material-symbols-outlined text-[15px]">delete</span>';

                btn.addEventListener('click', function () {
                    if (deletedImageIds.has(img.id)) {
                        deletedImageIds.delete(img.id);
                    } else {
                        deletedImageIds.add(img.id);
                    }
                    renderExistingImages();
                });

                card.appendChild(btn);
                existingImagesGrid.appendChild(card);
            });

            syncDeletedImageInputs();
        }

        renderExistingImages();

        // Xem trước ảnh mới chọn từ máy
        const inputHinhAnhFiles = document.getElementById('input-hinh-anh-files');
        const newImagesPreviewSection = document.getElementById('new-images-preview-section');
        const newImagesPreviewGrid = document.getElementById('new-images-preview-grid');
        const newImagesCount = document.getElementById('new-images-count');
        const btnClearNewImages = document.getElementById('btn-clear-new-images');

        let selectedNewFiles = [];
        let previewObjectUrls = [];

        function revokePreviewUrls() {
            previewObjectUrls.forEach(url => URL.revokeObjectURL(url));
            previewObjectUrls = [];
        }

        function syncFileInput() {
            const dt = new DataTransfer();
            selectedNewFiles.forEach(file => dt.items.add(file));
            inputHinhAnhFiles.files = dt.files;
        }

        function renderNewImagesPreview() {
            revokePreviewUrls();
            newImagesPreviewGrid.innerHTML = '';
            newImagesCount.textContent = selectedNewFiles.length;

            if (!selectedNewFiles.length) {
                newImagesPreviewSection.classList.add('hidden');
                newImagesPreviewSection.classList.remove('flex');
                return;
            }

            newImagesPreviewSection.classList.remove('hidden');
            newImagesPreviewSection.classList.add('flex');

            selectedNewFiles.forEach((file, index) => {
                const objectUrl = URL.createObjectURL(file);
                previewObjectUrls.push(objectUrl);

                const card = document.createElement('div');
                card.className = 'relative rounded-lg overflow-hidden bg-surface-container-lowest border border-emerald-200 shadow-sm';

                const imgEl = document.createElement('img');
                imgEl.src = objectUrl;
                imgEl.alt = file.name;
                imgEl.className = 'w-full aspect-[4/3] object-cover';
                card.appendChild(imgEl);

                const caption = document.createElement('div');
                caption.className = 'px-2 py-1 text-[10px] text-on-surface-variant truncate bg-surface-container-lowest';
                caption.textContent = file.name;
                caption.title = file.name;
                card.appendChild(caption);

                const badge = document.createElement('span');
                badge.className = 'absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-emerald-600 text-white text-[9px] font-bold uppercase shadow';
                badge.textContent = 'Mới';
                card.appendChild(badge);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'absolute top-1.5 right-1.5 w-6 h-6 rounded-md bg-black/70 hover:bg-rose-600 text-white flex items-center justify-center shadow cursor-pointer';
                removeBtn.title = 'Bỏ chọn ảnh này';
                removeBtn.innerHTML = '<span class="material-symbols-outlined text-[14px]">close</span>';
                removeBtn.addEventListener('click', function () {
                    selectedNewFiles.splice(index, 1);
                    syncFileInput();
                    renderNewImagesPreview();
                });
                card.appendChild(removeBtn);

                newImagesPreviewGrid.appendChild(card);
            });
        }

        if (inputHinhAnhFiles) {
            inputHinhAnhFiles.addEventListener('change', function () {
                selectedNewFiles = Array.from(this.files || []);
                renderNewImagesPreview();
            });
        }

        if (btnClearNewImages) {
            btnClearNewImages.addEventListener('click', function () {
                selectedNewFiles = [];
                syncFileInput();
                renderNewImagesPreview();
            });
        }
    })();
</script>
@endpush
