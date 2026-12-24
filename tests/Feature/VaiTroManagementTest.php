<?php

namespace Tests\Feature;

use App\Models\Quyen;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Database\Seeders\QuyenSeeder;
use Database\Seeders\TaiKhoanSeeder;
use Database\Seeders\VaiTroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class VaiTroManagementTest extends TestCase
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
    public function vaiTroCrud_KhiAdminThaoTacVaiTroTuyChinhVaCotLoi_ChanXoaCotLoiVaXoaMemTuyChinh(): void
    {
        $permIds = Quyen::whereIn('ma_quyen', ['admin.access', 'bao_cao.view'])->pluck('id')->all();

        $this->actingAs($this->admin)
            ->post('/admin/vai-tros', [
                'ten_vai_tro' => 'Kế toán trưởng',
                'quyen_ids' => $permIds,
            ])
            ->assertRedirect(route('admin.vai-tros.index'));

        $customRole = VaiTro::where('ten_vai_tro', 'Kế toán trưởng')->firstOrFail();

        $this->actingAs($this->admin)
            ->put('/admin/vai-tros/'.$customRole->id, [
                'ten_vai_tro' => 'Kiểm soát nội bộ',
                'quyen_ids' => [$permIds[0]],
            ])
            ->assertRedirect(route('admin.vai-tros.index'));

        $this->assertSame('Kiểm soát nội bộ', $customRole->fresh()->ten_vai_tro);
        $this->assertCount(1, $customRole->fresh('quyens')->quyens);

        $this->actingAs($this->admin)
            ->delete('/admin/vai-tros/2')
            ->assertRedirect(route('admin.vai-tros.index'))
            ->assertSessionHasErrors('error');
        $this->assertNotSoftDeleted('vai_tros', ['id' => 2]);

        $this->actingAs($this->admin)
            ->delete('/admin/vai-tros/'.$customRole->id)
            ->assertRedirect(route('admin.vai-tros.index'));
        $this->assertSoftDeleted('vai_tros', ['id' => $customRole->id]);
    }

    #[Test]
    public function store_KhiTrungTenVaiTro_TraVeLoiValidation(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/vai-tros', [
                'ten_vai_tro' => 'Khách hàng',
            ])
            ->assertSessionHasErrors('ten_vai_tro');
    }

    #[Test]
    public function createVaEditPages_HienThiFormChuanVaKiemTraQuyenVa404(): void
    {
        $receptionist = TaiKhoan::where('email', 'letan@hotelluxury.vn')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.vai-tros.create'))
            ->assertOk()
            ->assertSee('Tạo Vai Trò');

        $this->actingAs($receptionist)
            ->get(route('admin.vai-tros.create'))
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->get(route('admin.vai-tros.edit', 2))
            ->assertOk()
            ->assertSee('Nhân viên lễ tân');

        $this->actingAs($receptionist)
            ->get(route('admin.vai-tros.edit', 2))
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->get(route('admin.vai-tros.edit', 99999))
            ->assertNotFound();
    }
}
