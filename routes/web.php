<?php

use App\Http\Controllers\LoaiPhongController;
use App\Http\Controllers\PhongController;
use App\Http\Controllers\TaiKhoanController;
use App\Http\Controllers\VaiTroController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Hệ thống Quản Trị Khách Sạn Aura Hotel & Suites
|--------------------------------------------------------------------------
*/

// Trang chủ & Cổng khách hàng công khai
Route::get('/', [PhongController::class, 'clientIndex'])->name('home');
Route::get('/phongs', [PhongController::class, 'clientIndex'])->name('phongs.index');
Route::get('/phongs/{id}', [PhongController::class, 'clientShow'])->name('phongs.show');

// Luồng Xác thực (Guest Only)
Route::middleware('guest')->group(function () {
    Route::match(['get', 'post'], '/login', [TaiKhoanController::class, 'login'])->name('login');
    Route::post('/register', [TaiKhoanController::class, 'register'])->name('register');
    Route::post('/forgot-password', [TaiKhoanController::class, 'forgotPassword'])->name('forgot-password');
    Route::post('/reset-password', [TaiKhoanController::class, 'resetPassword'])->name('reset-password');
});

// Luồng Người dùng đã đăng nhập (Authenticated)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [TaiKhoanController::class, 'logout'])->name('logout');

    // Trang cá nhân khách hàng / thành viên
    Route::get('/profile', function () {
        return view('client.profile');
    })->name('client.profile');
    Route::get('/my-profile', function () {
        return view('client.profile');
    })->name('profile');

    Route::post('/profile', [TaiKhoanController::class, 'update'])->name('client.profile.update');
    Route::post('/profile/update', [TaiKhoanController::class, 'update'])->name('profile.update');
    Route::post('/change-password', [TaiKhoanController::class, 'changePassword'])->name('change-password');
});

// Phân hệ Quản trị (Áp dụng RBAC theo từng quyền hạn chi tiết)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'permission:admin.access'])->group(function () {
    // Bảng tổng quan Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Quản lý Tài khoản
    Route::get('/tai-khoans', [TaiKhoanController::class, 'index'])
        ->middleware('permission:tai_khoan.view')->name('tai-khoans.index');
    Route::get('/tai-khoans/create', [TaiKhoanController::class, 'create'])
        ->middleware('permission:tai_khoan.create')->name('tai-khoans.create');
    Route::post('/tai-khoans', [TaiKhoanController::class, 'store'])
        ->middleware('permission:tai_khoan.create')->name('tai-khoans.store');
    Route::get('/tai-khoans/{id}', [TaiKhoanController::class, 'show'])
        ->middleware('permission:tai_khoan.view')->name('tai-khoans.show');
    Route::put('/tai-khoans/{id}', [TaiKhoanController::class, 'update'])
        ->middleware('permission:tai_khoan.update')->name('tai-khoans.update');
    Route::delete('/tai-khoans/{id}', [TaiKhoanController::class, 'destroy'])
        ->middleware('permission:tai_khoan.delete')->name('tai-khoans.destroy');

    // Quản lý Loại phòng
    Route::get('/loai-phongs', [LoaiPhongController::class, 'index'])
        ->middleware('permission:loai_phong.view')->name('loai-phongs.index');
    Route::get('/loai-phongs/create', [LoaiPhongController::class, 'create'])
        ->middleware('permission:loai_phong.create')->name('loai-phongs.create');
    Route::post('/loai-phongs', [LoaiPhongController::class, 'store'])
        ->middleware('permission:loai_phong.create')->name('loai-phongs.store');
    Route::get('/loai-phongs/{loai_phong}/edit', [LoaiPhongController::class, 'edit'])
        ->middleware('permission:loai_phong.update')->name('loai-phongs.edit');
    Route::put('/loai-phongs/{loai_phong}', [LoaiPhongController::class, 'update'])
        ->middleware('permission:loai_phong.update')->name('loai-phongs.update');
    Route::patch('/loai-phongs/{loai_phong}', [LoaiPhongController::class, 'update'])
        ->middleware('permission:loai_phong.update');
    Route::delete('/loai-phongs/{loai_phong}', [LoaiPhongController::class, 'destroy'])
        ->middleware('permission:loai_phong.delete')->name('loai-phongs.destroy');

    // Quản lý Buồng phòng
    Route::get('/phongs', [PhongController::class, 'index'])
        ->middleware('permission:phong.view')->name('phongs.index');
    Route::get('/phongs/create', [PhongController::class, 'create'])
        ->middleware('permission:phong.create')->name('phongs.create');
    Route::post('/phongs', [PhongController::class, 'store'])
        ->middleware('permission:phong.create')->name('phongs.store');
    Route::get('/phongs/{phong}/edit', [PhongController::class, 'edit'])
        ->middleware('permission:phong.update')->name('phongs.edit');
    Route::put('/phongs/{phong}', [PhongController::class, 'update'])
        ->middleware('permission:phong.update')->name('phongs.update');
    Route::patch('/phongs/{phong}', [PhongController::class, 'update'])
        ->middleware('permission:phong.update');
    Route::patch('/phongs/{id}/status', [PhongController::class, 'updateStatus'])
        ->middleware('permission:phong.update_status')->name('phongs.update-status');
    Route::delete('/phongs/{phong}', [PhongController::class, 'destroy'])
        ->middleware('permission:phong.delete')->name('phongs.destroy');

    // Quản lý Vai trò & Ma trận Phân quyền
    Route::get('/vai-tros', [VaiTroController::class, 'index'])
        ->middleware('permission:vai_tro.view')->name('vai-tros.index');
    Route::get('/vai-tros/create', [VaiTroController::class, 'create'])
        ->middleware('permission:vai_tro.create')->name('vai-tros.create');
    Route::post('/vai-tros', [VaiTroController::class, 'store'])
        ->middleware('permission:vai_tro.create')->name('vai-tros.store');
    Route::get('/vai-tros/{vai_tro}/edit', [VaiTroController::class, 'edit'])
        ->middleware('permission:vai_tro.update')->name('vai-tros.edit');
    Route::put('/vai-tros/{vai_tro}', [VaiTroController::class, 'update'])
        ->middleware('permission:vai_tro.update')->name('vai-tros.update');
    Route::patch('/vai-tros/{vai_tro}', [VaiTroController::class, 'update'])
        ->middleware('permission:vai_tro.update');
    Route::delete('/vai-tros/{vai_tro}', [VaiTroController::class, 'destroy'])
        ->middleware('permission:vai_tro.delete')->name('vai-tros.destroy');
});
