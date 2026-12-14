<?php

namespace Tests\Feature;

use App\Models\TaiKhoan;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\TaiKhoanSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TaiKhoanManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            QuyenSeeder::class,
            VaiTroSeeder::class,
            TaiKhoanSeeder::class,
        ]);
    }

    #[Test]
    public function indexVaShow_KhiAdminLocVaXemChiTiet_HienThiDungHoac404(): void
    {
        $admin = TaiKhoan::where('email', 'admin@hotelluxury.vn')->firstOrFail();
        $customer = TaiKhoan::where('email', 'khachhang@gmail.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/tai-khoans?keyword=khachhang&vai_tro_id=3')
            ->assertOk()
            ->assertSee('khachhang@gmail.com');

        $this->actingAs($admin)
            ->get('/admin/tai-khoans/'.$customer->id)
            ->assertOk()
            ->assertSee($customer->ho_ten);

        $this->actingAs($admin)
            ->get('/admin/tai-khoans/99999')
            ->assertNotFound();
    }

    #[Test]
    public function updateVaDestroy_KhiAdminThaoTacTaiKhoan_CapNhatVaChanXoaTaiKhoanGoc(): void
    {
        $admin = TaiKhoan::where('email', 'admin@hotelluxury.vn')->firstOrFail();
        $target = TaiKhoan::create([
            'ma_tk' => 'TK_DEL',
            'ho_ten' => 'Tài Khoản Test',
            'email' => 'target@hotelluxury.vn',
            'mat_khau' => Hash::make('123456'),
            'vai_tro_id' => 3,
            'trang_thai' => 'hoat_dong',
        ]);
        $target->vaiTros()->sync([3]);

        $this->actingAs($admin)->put('/admin/tai-khoans/'.$target->id, [
            'ho_ten' => 'Tài Khoản Đã Sửa',
            'email' => $target->email,
            'vai_tro_ids' => [2, 3],
            'trang_thai' => 'khoa',
        ])->assertRedirect();

        $this->assertDatabaseHas('tai_khoans', [
            'id' => $target->id,
            'ho_ten' => 'Tài Khoản Đã Sửa',
            'trang_thai' => 'khoa',
        ]);

        $this->actingAs($admin)->delete('/admin/tai-khoans/'.$admin->id)
            ->assertSessionHasErrors('error');
        $this->assertNotSoftDeleted('tai_khoans', ['id' => $admin->id]);

        $this->actingAs($admin)->delete('/admin/tai-khoans/'.$target->id)
            ->assertRedirect(route('admin.tai-khoans.index'));
        $this->assertSoftDeleted('tai_khoans', ['id' => $target->id]);
    }

    #[Test]
    public function checkPermissionMiddleware_KhiTaiKhoanBiKhoa_TuDongDangXuatVeLogin(): void
    {
        $receptionist = TaiKhoan::where('email', 'letan@hotelluxury.vn')->firstOrFail();
        $receptionist->update(['trang_thai' => 'khoa']);

        $this->actingAs($receptionist)
            ->get('/admin')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
