<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vai_tro_quyen', function (Blueprint $table) {
            $table->foreignId('vai_tro_id')->constrained('vai_tros')->cascadeOnDelete();
            $table->foreignId('quyen_id')->constrained('quyens')->cascadeOnDelete();
            $table->primary(['vai_tro_id', 'quyen_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vai_tro_quyen');
    }
};
