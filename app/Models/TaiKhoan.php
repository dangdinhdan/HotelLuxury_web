<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class TaiKhoan extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'tai_khoans';

    protected $fillable = [
        'ma_tk',
        'ho_ten',
        'email',
        'mat_khau',
        'so_dien_thoai',
        'dia_chi',
        'avatar',
        'vai_tro_id',
        'email_verified_at',
        'trang_thai',
        'last_login_at',
    ];

    protected $hidden = [
        'mat_khau',
        'remember_token',
    ];

    /**
     * Cache danh sách mã quyền trong vòng đời request để tránh truy vấn lặp.
     */
    protected ?Collection $cachedPermissions = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'mat_khau' => 'hashed',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->mat_khau;
    }

    /**
     * Vai trò chính (giữ tương thích ngược với schema cũ).
     */
    public function vaiTro(): BelongsTo
    {
        return $this->belongsTo(VaiTro::class, 'vai_tro_id');
    }

    /**
     * Tất cả vai trò được gán cho tài khoản (quan hệ N-N).
     */
    public function vaiTros(): BelongsToMany
    {
        return $this->belongsToMany(VaiTro::class, 'tai_khoan_vai_tro', 'tai_khoan_id', 'vai_tro_id');
    }

    /**
     * Lấy danh sách vai trò hiệu lực (ưu tiên bảng N-N, fallback vai_tro_id nếu chưa sync).
     */
    public function getEffectiveRoles(): Collection
    {
        $roles = $this->relationLoaded('vaiTros')
            ? $this->vaiTros
            : $this->vaiTros()->with('quyens')->get();

        if ($roles->isEmpty() && $this->vai_tro_id) {
            $primaryRole = $this->vaiTro()->with('quyens')->first();
            if ($primaryRole) {
                return collect([$primaryRole]);
            }
        }

        return $roles;
    }

    /**
     * Kiểm tra tài khoản có phải Quản trị viên tối cao (ID = 1) không.
     */
    public function isSuperAdmin(): bool
    {
        return $this->getEffectiveRoles()->contains(fn ($role) => (int) $role->id === 1);
    }

    /**
     * Kiểm tra tài khoản có thuộc một trong các vai trò chỉ định (theo ID hoặc tên).
     */
    public function hasAnyRole(array|string|int $roles): bool
    {
        $targetRoles = is_array($roles) ? $roles : [$roles];
        $userRoles = $this->getEffectiveRoles();

        foreach ($targetRoles as $target) {
            foreach ($userRoles as $userRole) {
                if ((string) $userRole->id === (string) $target) {
                    return true;
                }
                if (is_string($target) && str_contains(strtolower($userRole->ten_vai_tro), strtolower($target))) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Lấy tập hợp mã quyền của tài khoản từ tất cả các vai trò.
     */
    public function getAllPermissionCodes(): Collection
    {
        if ($this->cachedPermissions !== null) {
            return $this->cachedPermissions;
        }

        $roles = $this->relationLoaded('vaiTros')
            ? $this->vaiTros->loadMissing('quyens')
            : $this->getEffectiveRoles();

        $roles->each(fn ($role) => $role->loadMissing('quyens'));

        $this->cachedPermissions = $roles
            ->flatMap(fn ($role) => $role->quyens->pluck('ma_quyen'))
            ->unique()
            ->values();

        return $this->cachedPermissions;
    }

    /**
     * Xóa cache quyền trong bộ nhớ sau khi thay đổi vai trò.
     */
    public function forgetCachedPermissions(): void
    {
        $this->cachedPermissions = null;
    }

    /**
     * Kiểm tra tài khoản có quyền cụ thể hay không.
     */
    public function hasPermission(string $maQuyen): bool
    {
        if ($this->trang_thai !== 'hoat_dong') {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->getAllPermissionCodes()->contains($maQuyen);
    }

    /**
     * Kiểm tra tài khoản có ít nhất 1 quyền trong danh sách không.
     */
    public function hasAnyPermission(array|string $maQuyens): bool
    {
        $permissions = is_array($maQuyens) ? $maQuyens : [$maQuyens];

        foreach ($permissions as $maQuyen) {
            if ($this->hasPermission($maQuyen)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Chuỗi tên các vai trò để hiển thị trên Header/Profile.
     */
    public function getRoleNamesAttribute(): string
    {
        $names = $this->getEffectiveRoles()->pluck('ten_vai_tro')->filter();

        return $names->isNotEmpty() ? $names->implode(', ') : 'Thành viên';
    }

    public function datPhongs(): HasMany
    {
        return $this->hasMany(DatPhong::class, 'tai_khoan_id');
    }

    public function datPhongsDaHuy(): HasMany
    {
        return $this->hasMany(DatPhong::class, 'nguoi_huy_id');
    }

    public function giaoDichs(): HasMany
    {
        return $this->hasMany(GiaoDich::class, 'tai_khoan_id');
    }
}
