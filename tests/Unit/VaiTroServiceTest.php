<?php

namespace Tests\Unit;

use App\Models\Quyen;
use App\Models\VaiTro;
use App\Services\VaiTroService;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class VaiTroServiceTest extends TestCase
{
    use RefreshDatabase;

    private VaiTroService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            QuyenSeeder::class,
            VaiTroSeeder::class,
        ]);

        $this->service = new VaiTroService;
    }

    #[Test]
    public function getAll_KhiCoDuLieu_TraVeDayDuVaiTro(): void
    {
        $roles = $this->service->getAll();

        $this->assertCount(3, $roles);
    }

    #[Test]
    public function getPermissionsGrouped_KhiCoDuLieu_GomNhomTheoPhanHe(): void
    {
        $grouped = $this->service->getPermissionsGrouped();

        $this->assertTrue($grouped->has('Hệ thống'));
        $this->assertTrue($grouped->has('Buồng phòng'));
    }

    #[Test]
    public function create_KhiTruyenQuyenTrungLap_TaoVaiTroVaDongBoKhongTrung(): void
    {
        $permIds = Quyen::whereIn('ma_quyen', ['admin.access', 'phong.view'])->pluck('id')->all();

        $created = $this->service->create([
            'ten_vai_tro' => 'Giám sát tầng',
            'quyen_ids' => [$permIds[0], $permIds[0], $permIds[1]],
        ]);

        $this->assertSame('Giám sát tầng', $created->ten_vai_tro);
        $this->assertCount(2, $created->quyens);
    }

    #[Test]
    public function update_KhiCapNhatVaiTroTuyChinh_ThayDoiTenVaDanhSachQuyen(): void
    {
        $permAccess = Quyen::where('ma_quyen', 'admin.access')->firstOrFail();
        $permStatus = Quyen::where('ma_quyen', 'phong.update_status')->firstOrFail();

        $created = $this->service->create([
            'ten_vai_tro' => 'Giám sát tầng',
            'quyen_ids' => [$permAccess->id],
        ]);

        $this->service->update($created->id, [
            'ten_vai_tro' => 'Trưởng ca buồng',
            'quyen_ids' => [$permStatus->id],
        ]);

        $fresh = $created->fresh('quyens');
        $this->assertSame('Trưởng ca buồng', $fresh->ten_vai_tro);
        $this->assertSame(['phong.update_status'], $fresh->quyens->pluck('ma_quyen')->all());
    }

    #[Test]
    public function update_KhiCapNhatVaiTroAdminGoc_GiuNguyenToanBoQuyen(): void
    {
        $totalPermissions = Quyen::count();

        $this->service->update(1, [
            'ten_vai_tro' => 'Quản trị viên (Admin)',
            'quyen_ids' => [],
        ]);

        $adminRole = VaiTro::with('quyens')->findOrFail(1);
        $this->assertCount($totalPermissions, $adminRole->quyens);
    }

    #[Test]
    public function delete_KhiXoaVaiTroCotLoi_TraVeFalse(): void
    {
        $this->assertFalse($this->service->delete(1));
        $this->assertFalse($this->service->delete(2));
        $this->assertFalse($this->service->delete(3));
    }

    #[Test]
    public function delete_KhiXoaVaiTroTuyChinh_XoaMemThanhCong(): void
    {
        $custom = $this->service->create([
            'ten_vai_tro' => 'Vai trò tạm',
            'quyen_ids' => [],
        ]);

        $this->assertTrue($this->service->delete($custom->id));
        $this->assertSoftDeleted('vai_tros', ['id' => $custom->id]);
    }
}
