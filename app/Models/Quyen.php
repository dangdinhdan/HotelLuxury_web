<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Quyen extends Model
{
    use HasFactory;

    protected $table = 'quyens';

    protected $fillable = [
        'ma_quyen',
        'ten_quyen',
        'nhom',
        'mo_ta',
    ];

    /**
     * Các vai trò sở hữu quyền này.
     */
    public function vaiTros(): BelongsToMany
    {
        return $this->belongsToMany(VaiTro::class, 'vai_tro_quyen', 'quyen_id', 'vai_tro_id');
    }
}
