<?php

namespace Tests\Feature;

use App\Models\LoaiPhong;
use App\Models\Phong;
use App\Models\Quyen;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Database\Seeders\KhachSanSeeder;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\TaiKhoanSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RbacAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            QuyenSeeder::class,
            VaiTroSeeder::class,
            TaiKhoanSeeder::class,
            KhachSanSeeder::class,
        ]);
    }

    #[Test]
    public function profileUpdate_KhiKhachHangTruyCapAdminHoacTuNangQuyen_BiChan403VaKhongDoiVaiTro(): void
    {
        $customer = TaiKhoan::where('email', 'khachhang@gmail.com')->firstOrFail();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/admin/phongs')->assertForbidden();
        $this->actingAs($customer)->get('/admin/tai-khoans')->assertForbidden();
        $this->actingAs($customer)->get('/admin/vai-tros')->assertForbidden();

        // Khách hàng tự cập nhật hồ sơ không thể nâng vai_tro_id hoặc vai_tro_ids
        $this->actingAs($customer)->post('/profile', [
            'ho_ten' => 'Khách Đổi Tên',
            'email' => $customer->email,
            'vai_tro_id' => 1,
            'vai_tro_ids' => [1],
            'trang_thai' => 'khoa',
        ])->assertRedirect();

        $customer->refresh();
        $this->assertSame('Khách Đổi Tên', $customer->ho_ten);
        $this->assertFalse($customer->hasPermission('admin.access'));
        $this->assertSame([3], $customer->vaiTros()->pluck('vai_tros.id')->all());
    }

    #[Test]
    public function adminRoutes_KhiLeTanTruyCap_ChiDuocQuyenCapVaBiChanQuyenQuanTriCao(): void
    {
        $receptionist = TaiKhoan::where('email', 'letan@hotelluxury.vn')->firstOrFail();
        $customer = TaiKhoan::where('email', 'khachhang@gmail.com')->firstOrFail();
        $phong = Phong::firstOrFail();
        $loaiPhong = LoaiPhong::firstOrFail();

        // Quyền được phép
        $this->actingAs($receptionist)->get('/admin')->assertOk();
        $this->actingAs($receptionist)->get('/admin/phongs')->assertOk();
        $this->actingAs($receptionist)->get('/admin/loai-phongs')->assertOk();
        $this->actingAs($receptionist)->get('/admin/tai-khoans')->assertOk();
        $this->actingAs($receptionist)->get('/admin/tai-khoans/'.$customer->id)->assertOk();

        // Đổi trạng thái phòng được phép
        $this->actingAs($receptionist)->patch('/admin/phongs/'.$phong->id.'/status', [
            'trang_thai' => 'dang_don',
        ])->assertRedirect();
        $this->assertSame('dang_don', $phong->fresh()->trang_thai);

        // Các hành động bị cấm (403)
        $this->actingAs($receptionist)->get('/admin/vai-tros')->assertForbidden();
        $this->actingAs($receptionist)->post('/admin/vai-tros', ['ten_vai_tro' => 'Hacker'])->assertForbidden();
        $this->actingAs($receptionist)->post('/admin/loai-phongs', [
            'ten_loai_phong' => 'VIP Test',
            'gia_mac_dinh' => 1000000,
            'so_nguoi_toi_da' => 2,
        ])->assertForbidden();
        $this->actingAs($receptionist)->delete('/admin/loai-phongs/'.$loaiPhong->id)->assertForbidden();
        $this->actingAs($receptionist)->put('/admin/tai-khoans/'.$customer->id, [
            'ho_ten' => 'Hack Name',
            'email' => $customer->email,
            'vai_tro_ids' => [1],
        ])->assertForbidden();
        $this->actingAs($receptionist)->delete('/admin/tai-khoans/'.$customer->id)->assertForbidden();
    }

    #[Test]
    public function taiKhoanUpdate_KhiAdminTaoVaiTroMoiVaGanNhieuVaiTro_HopNhatQuyenChinhXac(): void
    {
        $admin = TaiKhoan::where('email', 'admin@hotelluxury.vn')->firstOrFail();
        $quyenIds = Quyen::whereIn('ma_quyen', ['admin.access', 'loai_phong.view', 'loai_phong.create'])->pluck('id')->all();

        // Admin truy cập được ma trận phân quyền và tạo vai trò mới
        $this->actingAs($admin)->get('/admin/vai-tros')->assertOk();
        $this->actingAs($admin)->post('/admin/vai-tros', [
            'ten_vai_tro' => 'Quản lý hạng phòng',
            'quyen_ids' => $quyenIds,
        ])->assertRedirect('/admin/vai-tros');

        $customRole = VaiTro::where('ten_vai_tro', 'Quản lý hạng phòng')->firstOrFail();
        $this->assertCount(3, $customRole->quyens);

        // Tạo 1 nhân viên mới và gán đồng thời 2 vai trò: Lễ tân (2) + Quản lý hạng phòng
        $staff = TaiKhoan::create([
            'ma_tk' => 'TK_MULTI',
            'ho_ten' => 'Nhân Viên Đa Nhiệm',
            'email' => 'multirole@hotelluxury.vn',
            'mat_khau' => Hash::make('123456'),
            'vai_tro_id' => 3,
            'trang_thai' => 'hoat_dong',
        ]);

        $this->actingAs($admin)->put('/admin/tai-khoans/'.$staff->id, [
            'ho_ten' => $staff->ho_ten,
            'email' => $staff->email,
            'vai_tro_ids' => [2, $customRole->id],
            'trang_thai' => 'hoat_dong',
            'has_role_assignment' => '1',
        ])->assertRedirect();

        $staff = $staff->fresh(['vaiTros.quyens']);
        $this->assertTrue($staff->hasPermission('phong.update_status')); // từ vai trò Lễ tân (2)
        $this->assertTrue($staff->hasPermission('loai_phong.create'));   // từ vai trò Quản lý hạng phòng
        $this->assertFalse($staff->hasPermission('vai_tro.view'));       // không có ở cả 2 vai trò

        // Thực tế gọi endpoint thêm loại phòng -> thành công
        $this->actingAs($staff)->post('/admin/loai-phongs', [
            'ten_loai_phong' => 'Presidential Suite RBAC',
            'gia_mac_dinh' => 15000000,
            'so_nguoi_toi_da' => 4,
            'mo_ta' => 'Tạo bởi tài khoản đa vai trò',
        ])->assertRedirect('/admin/loai-phongs');

        $this->assertDatabaseHas('loai_phongs', ['ten_loai_phong' => 'Presidential Suite RBAC']);

        // Vẫn bị chặn vào trang phân quyền vai trò
        $this->actingAs($staff)->get('/admin/vai-tros')->assertForbidden();
    }
}
