@extends('layouts.admin')

@section('title', 'Cập Nhật Vai Trò - ' . $vaiTro->ten_vai_tro)
@section('page_title', 'Phân Quyền Vai Trò')

@section('content')
<div class="flex flex-col gap-space-lg max-w-5xl">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.vai-tros.index') }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-gray-900 font-semibold">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Quay lại ma trận vai trò</span>
        </a>
    </div>

    <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-1.5 w-full bg-gradient-to-r from-secondary-container via-secondary to-primary-container"></div>

        <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[26px]">tune</span>
            </div>
            <div>
                <h2 class="font-headline-md text-lg font-bold text-on-surface">Cập Nhật Vai Trò: {{ $vaiTro->ten_vai_tro }}</h2>
                <p class="text-xs text-on-surface-variant">Điều chỉnh tên chức vụ và ma trận quyền hạn chi tiết cho vai trò #{{ $vaiTro->id }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.vai-tros.update', $vaiTro->id) }}" class="p-6 space-y-5">
            @csrf
            @method('PUT')
            @include('admin.vai-tros._form')
        </form>
    </div>
</div>
@endsection
