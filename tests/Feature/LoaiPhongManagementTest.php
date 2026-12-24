<?php

namespace Tests\Feature;

use App\Models\LoaiPhong;
use App\Models\TaiKhoan;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\TaiKhoanSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LoaiPhongManagementTest extends TestCase
{
    use RefreshDatabase;

    private TaiKhoan $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            QuyenSeeder::class,
            VaiTroSeeder::class,
            TaiKhoanSeeder::class,
        ]);

        $this->admin = TaiKhoan::where('email', 'admin@hotelluxury.vn')->firstOrFail();
    }

    #[Test]
    public function loaiPhongCrud_KhiAdminNhapDuLieuHopLe_ThemSuaLocVaXoaMemThanhCong(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/loai-phongs', [
                'ten_loai_phong' => 'Garden Villa',
                'gia_mac_dinh' => 6500000,
                'so_nguoi_toi_da' => 4,
                'mo_ta' => 'Biệt thự sân vườn riêng tư',
            ])
            ->assertRedirect(route('admin.loai-phongs.index'));

        $loaiPhong = LoaiPhong::where('ten_loai_phong', 'Garden Villa')->firstOrFail();

        $this->actingAs($this->admin)
            ->get('/admin/loai-phongs?search=Garden&price_range=over-6')
            ->assertOk()
            ->assertSee('Garden Villa');

        $this->actingAs($this->admin)
            ->put('/admin/loai-phongs/'.$loaiPhong->id, [
                'ten_loai_phong' => 'Garden Pool Villa',
                'gia_mac_dinh' => 7500000,
                'so_nguoi_toi_da' => 5,
                'mo_ta' => 'Biệt thự có hồ bơi riêng',
            ])
            ->assertRedirect(route('admin.loai-phongs.index'));

        $this->assertDatabaseHas('loai_phongs', [
            'id' => $loaiPhong->id,
            'ten_loai_phong' => 'Garden Pool Villa',
            'so_nguoi_toi_da' => 5,
        ]);

        $this->actingAs($this->admin)
            ->delete('/admin/loai-phongs/'.$loaiPhong->id)
            ->assertRedirect(route('admin.loai-phongs.index'));

        $this->assertSoftDeleted('loai_phongs', ['id' => $loaiPhong->id]);
    }

    #[Test]
    public function store_KhiThieuTenGiaAmHoacSucChuaNhoHonMot_TraVeLoiValidation(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/loai-phongs', [
                'ten_loai_phong' => '',
                'gia_mac_dinh' => -100,
                'so_nguoi_toi_da' => 0,
            ])
            ->assertSessionHasErrors(['ten_loai_phong', 'gia_mac_dinh', 'so_nguoi_toi_da']);
    }

    #[Test]
    public function createVaEditPages_HienThiFormChuanVaKiemTraQuyenVa404(): void
    {
        $receptionist = TaiKhoan::where('email', 'letan@hotelluxury.vn')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.loai-phongs.create'))
            ->assertOk()
            ->assertSee('Thêm Loại Phòng Mới');

        $this->actingAs($receptionist)
            ->get(route('admin.loai-phongs.create'))
            ->assertForbidden();

        $loaiPhong = LoaiPhong::create([
            'ten_loai_phong' => 'Royal Suite',
            'gia_mac_dinh' => 8000000,
            'so_nguoi_toi_da' => 4,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.loai-phongs.edit', $loaiPhong->id))
            ->assertOk()
            ->assertSee('Chỉnh Sửa Loại Phòng: Royal Suite');

        $this->actingAs($receptionist)
            ->get(route('admin.loai-phongs.edit', $loaiPhong->id))
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->get(route('admin.loai-phongs.edit', 99999))
            ->assertNotFound();
    }
}
