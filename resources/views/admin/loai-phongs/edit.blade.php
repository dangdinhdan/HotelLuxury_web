@extends('layouts.admin')

@section('title', 'Chỉnh Sửa Loại Phòng - ' . $loaiPhong->ten_loai_phong)
@section('page_title', 'Chỉnh Sửa Loại Phòng')

@section('content')
<div class="flex flex-col gap-space-lg max-w-3xl">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.loai-phongs.index') }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-gray-900 font-semibold">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Quay lại danh sách loại phòng</span>
        </a>
    </div>

    <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-space-lg py-space-md bg-surface-container-low/50 border-b border-outline-variant/30 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[26px]">edit_note</span>
            </div>
            <div>
                <h2 class="font-headline-md text-lg font-bold text-on-surface">Chỉnh Sửa Loại Phòng: {{ $loaiPhong->ten_loai_phong }}</h2>
                <p class="text-xs text-on-surface-variant">Cập nhật đơn giá niêm yết, sức chứa tiêu chuẩn và mô tả hạng phòng</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.loai-phongs.update', $loaiPhong->id) }}" class="p-space-lg flex flex-col gap-space-md text-xs">
            @csrf
            @method('PUT')
            @include('admin.loai-phongs._form')
        </form>
    </div>
</div>
@endsection
