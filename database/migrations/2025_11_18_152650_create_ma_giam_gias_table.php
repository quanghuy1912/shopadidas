<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('magiamgia', function (Blueprint $table) {
            $table->id();
            $table->string('ma_code', 50)->unique(); // Ví dụ: SALE2024, TET2025
            $table->decimal('gia_tri_giam', 10, 2); // Số tiền giảm hoặc % giảm
            $table->string('loai_giam_gia')->default('tien_mat'); // 'tien_mat' hoặc 'phan_tram'
            $table->integer('so_luong_cho_phep')->default(0); // Tổng số mã có thể dùng
            $table->integer('so_luong_da_dung')->default(0); // Đếm số lần đã dùng
            $table->dateTime('ngay_bat_dau')->nullable();
            $table->dateTime('ngay_ket_thuc')->nullable(); // Hạn sử dụng
            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('magiamgia');
    }
};
