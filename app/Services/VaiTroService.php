<?php

namespace App\Services;

use App\Models\Quyen;
use App\Models\VaiTro;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;

class VaiTroService
{
    public function getAll(): Collection
    {
        return VaiTro::with('quyens')->withCount('taiKhoans')->get();
    }

    public function findById(int $id): ?VaiTro
    {
        return VaiTro::with('quyens')->find($id);
    }

    /**
     * Lấy toàn bộ danh sách quyền gom nhóm theo phân hệ để hiển thị trên UI ma trận phân quyền.
     */
    public function getPermissionsGrouped(): SupportCollection
    {
        return Quyen::orderBy('id')->get()->groupBy('nhom');
    }

    public function create(array $data): VaiTro
    {
        return DB::transaction(function () use ($data) {
            $vaiTro = VaiTro::create([
                'ten_vai_tro' => $data['ten_vai_tro'],
            ]);

            $quyenIds = array_values(array_unique(array_map('intval', $data['quyen_ids'] ?? [])));
            $vaiTro->quyens()->sync($quyenIds);

            return $vaiTro;
        });
    }

    public function update(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data) {
            $vaiTro = VaiTro::findOrFail($id);

            $updated = $vaiTro->update([
                'ten_vai_tro' => $data['ten_vai_tro'],
            ]);

            if ($id === 1) {
                // Quản trị viên tối cao luôn giữ toàn bộ quyền hạn để tránh tự khóa hệ thống
                $vaiTro->quyens()->sync(Quyen::pluck('id')->toArray());
            } elseif (array_key_exists('quyen_ids', $data)) {
                $quyenIds = array_values(array_unique(array_map('intval', $data['quyen_ids'] ?? [])));
                $vaiTro->quyens()->sync($quyenIds);
            }

            return $updated;
        });
    }

    public function delete(int $id): bool
    {
        // Không xóa 3 vai trò mặc định: Admin (1), Lễ tân (2), Khách hàng (3)
        if ($id <= 3) {
            return false;
        }

        $vaiTro = VaiTro::findOrFail($id);

        return (bool) $vaiTro->delete();
    }
}
