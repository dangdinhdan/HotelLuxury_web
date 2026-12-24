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

    #[Test]
    public function createVaEditPages_HienThiFormChuanVaKiemTraQuyenVa404(): void
    {
        $receptionist = TaiKhoan::where('email', 'letan@hotelluxury.vn')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.phongs.create'))
            ->assertOk()
            ->assertSee('Thiết Lập Thông Tin Phòng Mới');

        $this->actingAs($receptionist)
            ->get(route('admin.phongs.create'))
            ->assertForbidden();

        $phong = Phong::create([
            'so_phong' => '202',
            'loai_phong_id' => $this->loaiPhong->id,
            'gia_moi_dem' => 2600000,
            'suc_chua_toi_da' => 2,
            'tang' => 2,
            'trang_thai' => 'trong',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.phongs.edit', $phong->id))
            ->assertOk()
            ->assertSee('Chỉnh Sửa Thông Tin Buồng Phòng 202');

        $this->actingAs($receptionist)
            ->get(route('admin.phongs.edit', $phong->id))
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->get(route('admin.phongs.edit', 99999))
            ->assertNotFound();
    }

    #[Test]
    public function update_KhiXoaAnhCu_XoaFileVatLyVaTuDongGanAnhChinhMoi(): void
    {
        Storage::fake('public');
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->actingAs($this->admin)
            ->post('/admin/phongs', [
                'so_phong' => '601',
                'loai_phong_id' => $this->loaiPhong->id,
                'gia_moi_dem' => 3200000,
                'suc_chua_toi_da' => 2,
                'tang' => 6,
                'trang_thai' => 'trong',
                'hinh_anh_files' => [UploadedFile::fake()->createWithContent('601.png', $pngBytes)],
                'hinh_anh_url' => 'https://example.com/601-second.jpg',
            ])
            ->assertRedirect(route('admin.phongs.index'));

        $phong = Phong::with('hinhAnhs')->where('so_phong', '601')->firstOrFail();
        $primaryImg = $phong->hinhAnhs->firstWhere('is_primary', true);
        $secondImg = $phong->hinhAnhs->firstWhere('is_primary', false);
        $relativePath = ltrim(substr($primaryImg->url, strlen('/storage/')), '/');

        Storage::disk('public')->assertExists($relativePath);

        $this->actingAs($this->admin)
            ->put('/admin/phongs/'.$phong->id, [
                'so_phong' => '601',
                'loai_phong_id' => $this->loaiPhong->id,
                'gia_moi_dem' => 3200000,
                'suc_chua_toi_da' => 2,
                'tang' => 6,
                'trang_thai' => 'trong',
                'deleted_image_ids' => [$primaryImg->id],
            ])
            ->assertRedirect(route('admin.phongs.index'));

        $this->assertDatabaseMissing('hinh_anh_phongs', ['id' => $primaryImg->id]);
        Storage::disk('public')->assertMissing($relativePath);
        $this->assertTrue((bool) $secondImg->fresh()->is_primary);
    }
}
