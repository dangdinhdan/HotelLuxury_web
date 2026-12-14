<?php

namespace Tests\Unit;

use App\Models\DatPhong;
use App\Models\LoaiPhong;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use App\Services\PhongService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PhongServiceTest extends TestCase
{
    use RefreshDatabase;

    private PhongService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PhongService;
    }

    #[Test]
    public function getMetrics_KhiChuaCoPhong_TraVeTyLeLapDayBangKhong(): void
    {
        $emptyMetrics = $this->service->getMetrics();

        $this->assertSame(0, $emptyMetrics['total']);
        $this->assertSame(0, $emptyMetrics['ty_le_lap_day']);
    }

    #[Test]
    public function getMetrics_KhiCoPhongNhieuTrangThai_TinhDungSoLuongVaTyLe(): void
    {
        $loai = LoaiPhong::create([
            'ten_loai_phong' => 'Deluxe',
            'gia_mac_dinh' => 2000000,
            'so_nguoi_toi_da' => 2,
        ]);

        $this->service->create(['so_phong' => '101', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 2000000, 'suc_chua_toi_da' => 2, 'tang' => 1, 'trang_thai' => 'trong']);
        $this->service->create(['so_phong' => '102', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 2000000, 'suc_chua_toi_da' => 2, 'tang' => 1, 'trang_thai' => 'dang_o']);
        $this->service->create(['so_phong' => '201', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 2000000, 'suc_chua_toi_da' => 2, 'tang' => 2, 'trang_thai' => 'dang_don']);
        $this->service->create(['so_phong' => '202', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 2000000, 'suc_chua_toi_da' => 2, 'tang' => 2, 'trang_thai' => 'bao_tri']);

        $metrics = $this->service->getMetrics();

        $this->assertSame(4, $metrics['total']);
        $this->assertSame(1, $metrics['trong']);
        $this->assertSame(1, $metrics['dang_o']);
        $this->assertSame(1, $metrics['dang_don']);
        $this->assertSame(1, $metrics['bao_tri']);
        $this->assertSame(25.0, $metrics['ty_le_lap_day']);
    }

    #[Test]
    public function create_KhiCoAnhUploadVaUrl_LuuAnhVaDanhDauAnhChinh(): void
    {
        Storage::fake('public');
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $loai = LoaiPhong::create([
            'ten_loai_phong' => 'Ocean Suite',
            'gia_mac_dinh' => 3500000,
            'so_nguoi_toi_da' => 3,
        ]);

        $phong = $this->service->create(
            [
                'so_phong' => '301',
                'loai_phong_id' => $loai->id,
                'gia_moi_dem' => 3500000,
                'suc_chua_toi_da' => 3,
                'tang' => 3,
                'trang_thai' => 'trong',
            ],
            [UploadedFile::fake()->createWithContent('room-main.png', $pngBytes)],
            'https://example.com/room-extra.jpg'
        );

        $this->assertCount(2, $phong->hinhAnhs);
        $this->assertTrue((bool) $phong->hinhAnhs->first()->is_primary);
        $this->assertFalse((bool) $phong->hinhAnhs->last()->is_primary);
    }

    #[Test]
    public function getAll_KhiLocTheoTrangThaiAliasTangVaSoPhong_TraVeDungDanhSach(): void
    {
        $loai = LoaiPhong::create([
            'ten_loai_phong' => 'Ocean Suite',
            'gia_mac_dinh' => 3500000,
            'so_nguoi_toi_da' => 3,
        ]);

        $this->service->create(['so_phong' => '301', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 3500000, 'suc_chua_toi_da' => 3, 'tang' => 3, 'trang_thai' => 'trong']);
        $this->service->create(['so_phong' => '302', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 3500000, 'suc_chua_toi_da' => 3, 'tang' => 3, 'trang_thai' => 'dang_don']);

        $this->assertCount(1, $this->service->getAll(['trang_thai' => 'ready', 'tang' => 3, 'search' => '301']));
        $this->assertCount(1, $this->service->getAll(['trang_thai' => 'cleaning']));
    }

    #[Test]
    public function updateVaDelete_KhiThaoTacPhongHopLe_CapNhatVaXoaMemThanhCong(): void
    {
        $loai = LoaiPhong::create([
            'ten_loai_phong' => 'Ocean Suite',
            'gia_mac_dinh' => 3500000,
            'so_nguoi_toi_da' => 3,
        ]);

        $phong = $this->service->create(['so_phong' => '301', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 3500000, 'suc_chua_toi_da' => 3, 'tang' => 3, 'trang_thai' => 'trong']);

        $this->assertTrue($this->service->updateStatus($phong->id, 'dang_don'));
        $this->assertSame('dang_don', $phong->fresh()->trang_thai);

        $this->assertTrue($this->service->update($phong->id, ['so_phong' => '301A'], [], 'https://example.com/room-3.jpg'));
        $this->assertSame('301A', $phong->fresh()->so_phong);
        $this->assertCount(1, $phong->fresh('hinhAnhs')->hinhAnhs);

        $this->assertTrue($this->service->delete($phong->id));
        $this->assertSoftDeleted('phongs', ['id' => $phong->id]);
    }

    #[Test]
    public function findAvailableRooms_KhiCoDonDatTrungNgay_LoaiTruPhongDangGiuCho(): void
    {
        $role = VaiTro::create(['id' => 3, 'ten_vai_tro' => 'Khách hàng']);
        $customer = TaiKhoan::create([
            'ma_tk' => 'TK_BOOKER',
            'ho_ten' => 'Khách Đặt Phòng',
            'email' => 'booker@hotelluxury.vn',
            'mat_khau' => Hash::make('123456'),
            'vai_tro_id' => $role->id,
            'trang_thai' => 'hoat_dong',
        ]);

        $loai = LoaiPhong::create([
            'ten_loai_phong' => 'Suite',
            'gia_mac_dinh' => 4000000,
            'so_nguoi_toi_da' => 4,
        ]);

        $roomFree = $this->service->create(['so_phong' => '401', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 3000000, 'suc_chua_toi_da' => 4, 'tang' => 4, 'trang_thai' => 'trong']);
        $roomBooked = $this->service->create(['so_phong' => '402', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 3000000, 'suc_chua_toi_da' => 4, 'tang' => 4, 'trang_thai' => 'trong']);
        $roomCancelled = $this->service->create(['so_phong' => '403', 'loai_phong_id' => $loai->id, 'gia_moi_dem' => 5000000, 'suc_chua_toi_da' => 2, 'tang' => 4, 'trang_thai' => 'trong']);

        DatPhong::create([
            'ma_dat_phong' => 'DP_ACTIVE',
            'tai_khoan_id' => $customer->id,
            'phong_id' => $roomBooked->id,
            'ngay_dat' => now(),
            'ngay_nhan_phong' => '2026-12-20 14:00:00',
            'ngay_tra_phong' => '2026-12-23 12:00:00',
            'so_luong_nguoi' => 2,
            'gia_moi_dem' => 3000000,
            'tong_tien' => 9000000,
            'trang_thai' => 'da_xac_nhan',
        ]);

        DatPhong::create([
            'ma_dat_phong' => 'DP_CANCEL',
            'tai_khoan_id' => $customer->id,
            'phong_id' => $roomCancelled->id,
            'ngay_dat' => now(),
            'ngay_nhan_phong' => '2026-12-20 14:00:00',
            'ngay_tra_phong' => '2026-12-23 12:00:00',
            'so_luong_nguoi' => 2,
            'gia_moi_dem' => 5000000,
            'tong_tien' => 15000000,
            'trang_thai' => 'da_huy',
        ]);

        $available = $this->service->findAvailableRooms('2026-12-21', '2026-12-22', [
            'max_price' => 4000000,
            'suc_chua' => 3,
        ]);

        $this->assertSame([$roomFree->id], $available->pluck('id')->all());
    }
}
