<?php

namespace Tests\Feature;

use App\Models\DatPhong;
use App\Models\LoaiPhong;
use App\Models\Phong;
use App\Models\TaiKhoan;
use Database\Seeders\KhachSanSeeder;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\TaiKhoanSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ClientPortalTest extends TestCase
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
    public function clientIndex_KhiLocTheoLoaiGiaSucChuaVaNgayNhanTra_AnPhongDaDatTrungLich(): void
    {
        $loai = LoaiPhong::where('ten_loai_phong', 'Deluxe King Garden')->firstOrFail();
        $phong101 = Phong::where('so_phong', '101')->firstOrFail();
        $phong105 = Phong::where('so_phong', '105')->firstOrFail();
        $customer = TaiKhoan::where('email', 'khachhang@gmail.com')->firstOrFail();

        DatPhong::create([
            'ma_dat_phong' => 'DP_CLIENT_01',
            'tai_khoan_id' => $customer->id,
            'phong_id' => $phong101->id,
            'ngay_dat' => now(),
            'ngay_nhan_phong' => '2026-12-25 14:00:00',
            'ngay_tra_phong' => '2026-12-28 12:00:00',
            'so_luong_nguoi' => 2,
            'gia_moi_dem' => 1850000,
            'tong_tien' => 5550000,
            'trang_thai' => 'da_xac_nhan',
        ]);

        $response = $this->get('/phongs?loai_phong_id='.$loai->id.'&max_price=2000000&suc_chua=2&check_in=2026-12-26&check_out=2026-12-27');

        $response->assertOk()
            ->assertSee($phong105->so_phong)
            ->assertDontSee('Phòng '.$phong101->so_phong);
    }

    #[Test]
    public function clientShow_KhiPhongTonTaiHoacKhongTonTai_HienThiChiTietHoac404(): void
    {
        $phong = Phong::where('so_phong', '101')->firstOrFail();

        $this->get('/phongs/'.$phong->id)
            ->assertOk()
            ->assertSee('101');

        $this->get('/phongs/999999')
            ->assertNotFound();
    }
}
