<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VaiTro extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vai_tros';

    protected $fillable = [
        'ten_vai_tro',
    ];

    /**
     * Các tài khoản thuộc vai trò này (quan hệ N-N).
     */
    public function taiKhoans(): BelongsToMany
    {
        return $this->belongsToMany(TaiKhoan::class, 'tai_khoan_vai_tro', 'vai_tro_id', 'tai_khoan_id');
    }

    /**
     * Danh sách quyền hạn được cấp cho vai trò (quan hệ N-N).
     */
    public function quyens(): BelongsToMany
    {
        return $this->belongsToMany(Quyen::class, 'vai_tro_quyen', 'vai_tro_id', 'quyen_id');
    }

    /**
     * Kiểm tra vai trò có quyền cụ thể không.
     */
    public function hasPermission(string $maQuyen): bool
    {
        if ((int) $this->id === 1) {
            return true;
        }

        return $this->quyens->contains('ma_quyen', $maQuyen);
    }
}
