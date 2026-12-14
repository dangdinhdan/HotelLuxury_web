<?php

namespace Tests\Feature;

use App\Models\LoaiPhong;
use App\Models\Phong;
use App\Models\TaiKhoan;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\TaiKhoanSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PhongManagementTest extends TestCase
{
    use RefreshDatabase;

    private TaiKhoan $admin;

    private LoaiPhong $loaiPhong;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            QuyenSeeder::class,
            VaiTroSeeder::class,
            TaiKhoanSeeder::class,
        ]);

        $this->admin = TaiKhoan::where('email', 'admin@hotelluxury.vn')->firstOrFail();
        $this->loaiPhong = LoaiPhong::create([
            'ten_loai_phong' => 'Deluxe King',
            'gia_mac_dinh' => 2500000,
            'so_nguoi_toi_da' => 2,
        ]);
    }

    #[Test]
    public function phongCrudVaUpdateStatus_KhiAdminThaoTacHopLe_LuuAnhCapNhatVaTraJson(): void
    {
        Storage::fake('public');
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->actingAs($this->admin)
            ->post('/admin/phongs', [
                'so_phong' => '501',
                'loai_phong_id' => $this->loaiPhong->id,
                'gia_moi_dem' => 2800000,
                'suc_chua_toi_da' => 2,
                'dien_tich' => 45,
                'tang' => 5,
                'mo_ta' => 'Phòng tầng cao view biển',
                'trang_thai' => 'trong',
                'hinh_anh_files' => [UploadedFile::fake()->createWithContent('501.png', $pngBytes)],
                'hinh_anh_url' => 'https://example.com/501-extra.jpg',
            ])
            ->assertRedirect(route('admin.phongs.index'));

        $phong = Phong::where('so_phong', '501')->firstOrFail();
        $this->assertCount(2, $phong->hinhAnhs);

        $this->actingAs($this->admin)
            ->get('/admin/phongs?search=501&tang=5&trang_thai=trong')
            ->assertOk()
            ->assertSee('501');

        $this->actingAs($this->admin)
            ->put('/admin/phongs/'.$phong->id, [
                'so_phong' => '501',
                'loai_phong_id' => $this->loaiPhong->id,
                'gia_moi_dem' => 3000000,
                'suc_chua_toi_da' => 3,
                'dien_tich' => 48,
                'tang' => 5,
                'trang_thai' => 'trong',
            ])
            ->assertRedirect(route('admin.phongs.index'));

        $this->assertSame(3, (int) $phong->fresh()->suc_chua_toi_da);

        $this->actingAs($this->admin)
            ->patchJson('/admin/phongs/'.$phong->id.'/status', ['trang_thai' => 'bao_tri'])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame('bao_tri', $phong->fresh()->trang_thai);

        $this->actingAs($this->admin)
            ->delete('/admin/phongs/'.$phong->id)
            ->assertRedirect(route('admin.phongs.index'));

        $this->assertSoftDeleted('phongs', ['id' => $phong->id]);
    }

    #[Test]
    public function store_KhiTrungSoPhongHoacSaiTrangThai_TraVeLoiValidation(): void
    {
        Phong::create([
            'so_phong' => '101',
            'loai_phong_id' => $this->loaiPhong->id,
            'gia_moi_dem' => 2500000,
            'suc_chua_toi_da' => 2,
            'tang' => 1,
            'trang_thai' => 'trong',
        ]);

        $this->actingAs($this->admin)
            ->post('/admin/phongs', [
                'so_phong' => '101',
                'loai_phong_id' => $this->loaiPhong->id,
                'gia_moi_dem' => 2500000,
                'suc_chua_toi_da' => 2,
                'tang' => 1,
                'trang_thai' => 'invalid_status',
            ])
            ->assertSessionHasErrors(['so_phong', 'trang_thai']);
    }
}
