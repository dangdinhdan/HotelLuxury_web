<?php

namespace Tests\Unit;

use App\Models\TaiKhoan;
use App\Models\VaiTro;
use App\Services\TaiKhoanService;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TaiKhoanServiceTest extends TestCase
{
    use RefreshDatabase;

    private TaiKhoanService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            QuyenSeeder::class,
            VaiTroSeeder::class,
        ]);

        $this->service = new TaiKhoanService;
    }

    #[Test]
    public function register_KhiDuLieuHopLe_TaoMaTkVaGanVaiTroKhachHang(): void
    {
        $user = $this->service->register([
            'ho_ten' => 'Trần Minh Anh',
            'email' => 'minhanh@example.com',
            'mat_khau' => 'password123',
            'so_dien_thoai' => '0909123456',
        ]);

        $this->assertStringStartsWith('TK_', $user->ma_tk);
        $this->assertSame(3, (int) $user->vai_tro_id);
        $this->assertSame([3], $user->vaiTros()->pluck('vai_tros.id')->all());
    }

    #[Test]
    public function attemptLogin_KhiDungMatKhauSaiMatKhauHoacBiKhoa_TraVeDungKetQua(): void
    {
        $user = $this->service->register([
            'ho_ten' => 'Trần Minh Anh',
            'email' => 'minhanh@example.com',
            'mat_khau' => 'password123',
        ]);

        $this->assertNull($this->service->attemptLogin('minhanh@example.com', 'wrongpass'));

        $logged = $this->service->attemptLogin('minhanh@example.com', 'password123');
        $this->assertNotNull($logged);
        $this->assertNotNull($logged->last_login_at);

        $user->update(['trang_thai' => 'khoa']);
        $this->assertNull($this->service->attemptLogin('minhanh@example.com', 'password123'));
    }

    #[Test]
    public function getFiltered_KhiLocTheoTuKhoaVaNhieuVaiTro_TraVeDungDanhSach(): void
    {
        $placeholderRole = VaiTro::create(['ten_vai_tro' => 'Hệ thống']);
        $this->service->register([
            'ho_ten' => 'Tài Khoản Gốc',
            'email' => 'root.placeholder@example.com',
            'mat_khau' => 'password123',
            'vai_tro_id' => $placeholderRole->id,
        ]);

        $staff = $this->service->register([
            'ho_ten' => 'Lê Hoàng Nam',
            'email' => 'nam.staff@example.com',
            'mat_khau' => 'password123',
            'so_dien_thoai' => '0988777666',
        ]);
        $this->service->update($staff->id, [
            'vai_tro_ids' => [2, 3],
        ]);

        $this->assertCount(1, $this->service->search('0988777666'));
        $this->assertCount(1, $this->service->getFiltered('Hoàng Nam', 2));
        $this->assertCount(1, $this->service->getFiltered(null, 3));
        $this->assertCount(0, $this->service->getFiltered(null, 1));
    }

    #[Test]
    public function update_KhiCapNhatTaiKhoanGocId1_KhongChoGoVaiTroAdmin(): void
    {
        $rootAdmin = TaiKhoan::create([
            'id' => 1,
            'ma_tk' => 'TK_ADMIN',
            'ho_ten' => 'Root Admin',
            'email' => 'root@hotelluxury.vn',
            'mat_khau' => Hash::make('admin123'),
            'vai_tro_id' => 1,
            'trang_thai' => 'hoat_dong',
        ]);
        $rootAdmin->vaiTros()->sync([1]);

        $this->service->update(1, [
            'ho_ten' => 'Root Admin Updated',
            'vai_tro_ids' => [2],
        ]);

        $roleIds = $rootAdmin->fresh()->vaiTros()->pluck('vai_tros.id')->all();
        $this->assertContains(1, $roleIds);
        $this->assertContains(2, $roleIds);
    }

    #[Test]
    public function changePasswordVaResetPassword_KhiMatKhauHoacTokenDungSai_XuLyChinhXac(): void
    {
        $user = $this->service->register([
            'ho_ten' => 'Nguyễn Bảo',
            'email' => 'bao@example.com',
            'mat_khau' => 'oldpass123',
        ]);

        $this->assertFalse($this->service->changePassword($user->id, 'wrongold', 'newpass123'));
        $this->assertTrue($this->service->changePassword($user->id, 'oldpass123', 'newpass123'));
        $this->assertNotNull($this->service->attemptLogin('bao@example.com', 'newpass123'));

        $token = $this->service->createResetToken('bao@example.com');
        $this->assertFalse($this->service->resetPassword('bao@example.com', 'invalid-token', 'reset123'));
        $this->assertTrue($this->service->resetPassword('bao@example.com', $token, 'reset123'));
        $this->assertNotNull($this->service->attemptLogin('bao@example.com', 'reset123'));
    }

    #[Test]
    public function softDelete_KhiXoaTaiKhoan_XoaMemThanhCong(): void
    {
        $user = $this->service->register([
            'ho_ten' => 'Nguyễn Bảo',
            'email' => 'bao@example.com',
            'mat_khau' => 'oldpass123',
        ]);

        $this->assertTrue($this->service->softDelete($user->id));
        $this->assertSoftDeleted('tai_khoans', ['id' => $user->id]);
    }
}
