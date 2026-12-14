<?php

namespace Tests\Unit;

use App\Models\Quyen;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TaiKhoanModelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            QuyenSeeder::class,
            VaiTroSeeder::class,
        ]);
    }

    #[Test]
    public function getEffectiveRoles_KhiBangPivotRong_FallbackVeVaiTroChinh(): void
    {
        $user = TaiKhoan::create([
            'ma_tk' => 'TK_FALLBACK',
            'ho_ten' => 'Người Dùng Fallback',
            'email' => 'fallback@hotelluxury.vn',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro_id' => 2,
            'trang_thai' => 'hoat_dong',
        ]);

        $roles = $user->getEffectiveRoles();

        $this->assertCount(1, $roles);
        $this->assertSame(2, (int) $roles->first()->id);
        $this->assertTrue($user->hasPermission('phong.update_status'));
    }

    #[Test]
    public function hasPermission_KhiLaSuperAdminHoatDong_TraVeTrueVoiMoiQuyen(): void
    {
        $admin = TaiKhoan::create([
            'ma_tk' => 'TK_SUP',
            'ho_ten' => 'Super Admin',
            'email' => 'super@hotelluxury.vn',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro_id' => 1,
            'trang_thai' => 'hoat_dong',
        ]);
        $admin->vaiTros()->sync([1]);

        $this->assertTrue($admin->isSuperAdmin());
        $this->assertTrue($admin->hasPermission('any.arbitrary.permission'));
        $this->assertTrue($admin->hasAnyPermission(['missing.perm', 'vai_tro.delete']));
    }

    #[Test]
    public function hasPermission_KhiTaiKhoanBiKhoa_TraVeFalseKeCaSuperAdmin(): void
    {
        $admin = TaiKhoan::create([
            'ma_tk' => 'TK_LOCKED_ADMIN',
            'ho_ten' => 'Locked Admin',
            'email' => 'lockedadmin@hotelluxury.vn',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro_id' => 1,
            'trang_thai' => 'khoa',
        ]);
        $admin->vaiTros()->sync([1]);

        $this->assertFalse($admin->hasPermission('admin.access'));
        $this->assertFalse($admin->hasAnyPermission(['admin.access']));
    }

    #[Test]
    public function hasAnyRole_KhiTruyenIdHoacTenVaiTro_KiemTraDungKetQua(): void
    {
        $user = TaiKhoan::create([
            'ma_tk' => 'TK_ROLECHECK',
            'ho_ten' => 'Kiểm Tra Vai Trò',
            'email' => 'rolecheck@hotelluxury.vn',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro_id' => 2,
            'trang_thai' => 'hoat_dong',
        ]);
        $user->vaiTros()->sync([2]);

        $this->assertTrue($user->hasAnyRole(2));
        $this->assertTrue($user->hasAnyRole(['1', '2']));
        $this->assertTrue($user->hasAnyRole('lễ tân'));
        $this->assertFalse($user->hasAnyRole([1, 3]));
        $this->assertSame('Nhân viên lễ tân', $user->role_names);
    }

    #[Test]
    public function getAllPermissionCodes_KhiGanThemVaiTroVaXoaCache_HopNhatQuyenKhongTrungLap(): void
    {
        $roleA = VaiTro::create(['ten_vai_tro' => 'Kiểm toán']);
        $roleB = VaiTro::create(['ten_vai_tro' => 'Quản lý phòng']);

        $permViewReport = Quyen::where('ma_quyen', 'bao_cao.view')->firstOrFail();
        $permCreateRoom = Quyen::where('ma_quyen', 'phong.create')->firstOrFail();
        $permAccess = Quyen::where('ma_quyen', 'admin.access')->firstOrFail();

        $roleA->quyens()->sync([$permAccess->id, $permViewReport->id]);
        $roleB->quyens()->sync([$permAccess->id, $permCreateRoom->id]);

        $user = TaiKhoan::create([
            'ma_tk' => 'TK_MERGE',
            'ho_ten' => 'Nhân Viên Hợp Nhất',
            'email' => 'merge@hotelluxury.vn',
            'mat_khau' => Hash::make('secret123'),
            'vai_tro_id' => $roleA->id,
            'trang_thai' => 'hoat_dong',
        ]);
        $user->vaiTros()->sync([$roleA->id]);

        $this->assertTrue($user->hasPermission('bao_cao.view'));
        $this->assertFalse($user->hasPermission('phong.create'));

        $user->vaiTros()->sync([$roleA->id, $roleB->id]);
        $user->forgetCachedPermissions();

        $codes = $user->getAllPermissionCodes();
        $this->assertCount(3, $codes);
        $this->assertTrue($user->hasPermission('phong.create'));
        $this->assertSame('Kiểm toán, Quản lý phòng', $user->role_names);
    }
}
