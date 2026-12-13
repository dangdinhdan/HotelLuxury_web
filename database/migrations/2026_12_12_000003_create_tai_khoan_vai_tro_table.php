<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tai_khoan_vai_tro', function (Blueprint $table) {
            $table->foreignId('tai_khoan_id')->constrained('tai_khoans')->cascadeOnDelete();
            $table->foreignId('vai_tro_id')->constrained('vai_tros')->cascadeOnDelete();
            $table->primary(['tai_khoan_id', 'vai_tro_id']);
        });

        // Cho phép cột vai_tro_id có thể null để ưu tiên quan hệ N-N
        Schema::table('tai_khoans', function (Blueprint $table) {
            $table->foreignId('vai_tro_id')->nullable()->change();
        });

        // Đồng bộ dữ liệu vai trò hiện có sang bảng trung gian tai_khoan_vai_tro
        $existingUsers = DB::table('tai_khoans')->whereNotNull('vai_tro_id')->get(['id', 'vai_tro_id']);
        foreach ($existingUsers as $user) {
            DB::table('tai_khoan_vai_tro')->updateOrInsert(
                ['tai_khoan_id' => $user->id, 'vai_tro_id' => $user->vai_tro_id],
                ['tai_khoan_id' => $user->id, 'vai_tro_id' => $user->vai_tro_id]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tai_khoan_vai_tro');
    }
};
