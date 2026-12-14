<?php

namespace Tests\Feature;

use App\Models\TaiKhoan;
use App\Services\TaiKhoanService;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\TaiKhoanSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AuthAndProfileTest extends TestCase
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
    public function register_KhiDuLieuHopLe_TaoTaiKhoanKhachHangVaDangNhap(): void
    {
        $this->get('/login')->assertOk();

        $response = $this->post('/register', [
            'ho_ten' => 'Khách Mới',
            'email' => 'newguest@example.com',
            'mat_khau' => 'secret123',
            'mat_khau_confirmation' => 'secret123',
            'so_dien_thoai' => '0901112223',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('tai_khoans', [
            'email' => 'newguest@example.com',
            'vai_tro_id' => 3,
        ]);
    }

    #[Test]
    public function login_KhiThongTinDungSaiHoacTaiKhoanBiKhoa_DieuHuongVaChanDung(): void
    {
        $this->post('/login', [
            'email' => 'admin@hotelluxury.vn',
            'mat_khau' => 'wrong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'admin@hotelluxury.vn',
            'mat_khau' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $customer = TaiKhoan::where('email', 'khachhang@gmail.com')->firstOrFail();
        $customer->update(['trang_thai' => 'khoa']);

        $this->post('/login', [
            'email' => 'khachhang@gmail.com',
            'mat_khau' => 'khach123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    #[Test]
    public function profileUpdateVaChangePassword_KhiDaDangNhap_CapNhatThongTinVaDoiMatKhau(): void
    {
        $customer = TaiKhoan::where('email', 'khachhang@gmail.com')->firstOrFail();

        $this->actingAs($customer)->get('/profile')->assertOk();
        $this->actingAs($customer)->get('/my-profile')->assertOk();

        $this->actingAs($customer)->post('/profile/update', [
            'ho_ten' => 'Nguyễn Văn Đã Đổi',
            'email' => $customer->email,
            'so_dien_thoai' => '0999888777',
            'dia_chi' => 'Đà Nẵng',
        ])->assertRedirect();

        $this->assertDatabaseHas('tai_khoans', [
            'id' => $customer->id,
            'ho_ten' => 'Nguyễn Văn Đã Đổi',
            'dia_chi' => 'Đà Nẵng',
        ]);

        $this->actingAs($customer)->post('/change-password', [
            'old_password' => 'sai-mat-khau',
            'new_password' => 'newpass123',
            'new_password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('old_password');

        $this->actingAs($customer)->post('/change-password', [
            'old_password' => 'khach123',
            'new_password' => 'newpass123',
            'new_password_confirmation' => 'newpass123',
        ])->assertSessionHas('success');
    }

    #[Test]
    public function resetPassword_KhiTokenHopLeHoacSai_KhoiPhucMatKhauDungQuyTrinh(): void
    {
        $this->post('/forgot-password', [
            'email' => 'khachhang@gmail.com',
        ])->assertSessionHas('success');

        $token = app(TaiKhoanService::class)->createResetToken('khachhang@gmail.com');

        $this->post('/reset-password', [
            'email' => 'khachhang@gmail.com',
            'token' => 'wrong-token',
            'new_password' => 'resetpass123',
            'new_password_confirmation' => 'resetpass123',
        ])->assertSessionHasErrors('token');

        $this->post('/reset-password', [
            'email' => 'khachhang@gmail.com',
            'token' => $token,
            'new_password' => 'resetpass123',
            'new_password_confirmation' => 'resetpass123',
        ])->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'khachhang@gmail.com',
            'mat_khau' => 'resetpass123',
        ])->assertRedirect(route('home'));
    }

    #[Test]
    public function protectedRoutes_KhiChuaDangNhap_ChuyenHuongVeLogin(): void
    {
        $this->get('/profile')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));
    }
}
