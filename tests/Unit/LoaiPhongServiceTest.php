<?php

namespace Tests\Unit;

use App\Services\LoaiPhongService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LoaiPhongServiceTest extends TestCase
{
    use RefreshDatabase;

    private LoaiPhongService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LoaiPhongService;
    }

    #[Test]
    public function getAll_KhiLocTheoTenVaKhoangGia_SapXepTangDanVaTraVeDungKetQua(): void
    {
        $standard = $this->service->create([
            'ten_loai_phong' => 'Standard Room',
            'mo_ta' => 'Phòng tiêu chuẩn',
            'gia_mac_dinh' => 1500000,
            'so_nguoi_toi_da' => 2,
        ]);

        $deluxe = $this->service->create([
            'ten_loai_phong' => 'Deluxe Suite',
            'mo_ta' => 'Phòng cao cấp',
            'gia_mac_dinh' => 4500000,
            'so_nguoi_toi_da' => 3,
        ]);

        $penthouse = $this->service->create([
            'ten_loai_phong' => 'Royal Penthouse',
            'mo_ta' => 'Hạng sang nhất',
            'gia_mac_dinh' => 9500000,
            'so_nguoi_toi_da' => 4,
        ]);

        $all = $this->service->getAll();
        $this->assertSame([$standard->id, $deluxe->id, $penthouse->id], $all->pluck('id')->all());

        $this->assertCount(1, $this->service->getAll(['search' => 'Deluxe']));
        $this->assertCount(1, $this->service->getAll(['price_range' => 'under-3']));
        $this->assertCount(1, $this->service->getAll(['price_range' => '3-6']));
        $this->assertCount(1, $this->service->getAll(['price_range' => 'over-6']));
    }

    #[Test]
    public function findById_KhiIdTonTaiHoacKhong_TraVeModelHoacNull(): void
    {
        $created = $this->service->create([
            'ten_loai_phong' => 'Deluxe Suite',
            'gia_mac_dinh' => 4500000,
            'so_nguoi_toi_da' => 3,
        ]);

        $found = $this->service->findById($created->id);
        $this->assertNotNull($found);
        $this->assertSame('Deluxe Suite', $found->ten_loai_phong);
        $this->assertNull($this->service->findById(99999));
    }

    #[Test]
    public function update_KhiDuLieuHopLe_CapNhatLoaiPhongThanhCong(): void
    {
        $created = $this->service->create([
            'ten_loai_phong' => 'Standard Room',
            'gia_mac_dinh' => 1500000,
            'so_nguoi_toi_da' => 2,
        ]);

        $result = $this->service->update($created->id, [
            'ten_loai_phong' => 'Superior Garden',
            'mo_ta' => 'Đã nâng cấp',
            'gia_mac_dinh' => 2200000,
            'so_nguoi_toi_da' => 2,
        ]);

        $this->assertTrue($result);
        $this->assertSame('Superior Garden', $created->fresh()->ten_loai_phong);
    }

    #[Test]
    public function delete_KhiXoaLoaiPhong_XoaMemThanhCong(): void
    {
        $created = $this->service->create([
            'ten_loai_phong' => 'Royal Penthouse',
            'gia_mac_dinh' => 9500000,
            'so_nguoi_toi_da' => 4,
        ]);

        $this->assertTrue($this->service->delete($created->id));
        $this->assertSoftDeleted('loai_phongs', ['id' => $created->id]);
    }
}
