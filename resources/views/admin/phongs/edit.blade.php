@extends('layouts.admin')

@section('title', 'Chỉnh Sửa Buồng Phòng ' . $phong->so_phong)
@section('page_title', 'Chỉnh Sửa Buồng Phòng')

@section('content')
<div class="flex flex-col gap-space-lg max-w-5xl">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.phongs.index') }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-gray-900 font-semibold">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Quay lại sơ đồ buồng phòng</span>
        </a>
    </div>

    <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-1.5 w-full bg-gradient-to-r from-secondary-container via-secondary to-primary-container"></div>

        <div class="px-gutter-lg pt-space-lg pb-space-md flex items-start gap-space-md border-b border-gray-100">
            <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center text-secondary shrink-0">
                <span class="material-symbols-outlined text-[26px]">edit_note</span>
            </div>
            <div class="flex flex-col gap-0.5">
                <h2 class="font-headline-md text-lg font-bold text-on-surface">Chỉnh Sửa Thông Tin Buồng Phòng {{ $phong->so_phong }}</h2>
                <p class="font-body-sm text-xs text-on-surface-variant">Cập nhật vị trí tầng, hạng phòng, biểu giá, quản lý hình ảnh và trạng thái vận hành</p>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.phongs.update', $phong->id) }}" class="px-gutter-lg py-space-md flex flex-col gap-space-lg text-xs">
            @csrf
            @method('PUT')
            @include('admin.phongs._form')
        </form>
    </div>
</div>
@endsection
