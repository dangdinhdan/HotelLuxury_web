<?php

namespace Database\Seeders;

use App\Models\Quyen;
use App\Models\VaiTro;
use Illuminate\Database\Seeder;

class VaiTroSeeder extends Seeder
{
    public function run(): void
    {
        $vaiTros = [
            ['id' => 1, 'ten_vai_tro' => 'Quản trị viên (Admin)'],
            ['id' => 2, 'ten_vai_tro' => 'Nhân viên lễ tân'],
            ['id' => 3, 'ten_vai_tro' => 'Khách hàng'],
        ];

        foreach ($vaiTros as $item) {
            VaiTro::updateOrCreate(['id' => $item['id']], $item);
        }

        // Gán toàn bộ quyền cho Quản trị viên (id = 1)
        $allPermissionIds = Quyen::pluck('id')->toArray();
        $adminRole = VaiTro::find(1);
        if ($adminRole && ! empty($allPermissionIds)) {
            $adminRole->quyens()->sync($allPermissionIds);
        }

        // Gán quyền cho Nhân viên lễ tân (id = 2):
        // Xem sơ đồ phòng & đổi trạng thái phòng, xem danh sách tài khoản, plus nghiệp vụ đặt phòng/thanh toán giai đoạn 4+
        $receptionistCodes = [
            'admin.access',
            'dashboard.view',
            'tai_khoan.view',
            'loai_phong.view',
            'phong.view',
            'phong.update_status',
            'dat_phong.view',
            'dat_phong.create',
            'dat_phong.checkin',
            'dat_phong.checkout',
            'dat_phong.cancel',
            'giao_dich.view',
            'giao_dich.confirm',
            'hoa_don.view',
            'danh_gia.view',
        ];
        $receptionistRole = VaiTro::find(2);
        if ($receptionistRole) {
            $receptionistPermissionIds = Quyen::whereIn('ma_quyen', $receptionistCodes)->pluck('id')->toArray();
            $receptionistRole->quyens()->sync($receptionistPermissionIds);
        }

        // Khách hàng (id = 3) không có quyền truy cập khu vực quản trị
        $customerRole = VaiTro::find(3);
        if ($customerRole) {
            $customerRole->quyens()->sync([]);
        }
    }
}
