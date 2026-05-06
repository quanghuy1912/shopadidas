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
        Schema::create('bienthesanpham', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sanpham_id')->constrained('sanpham')->onDelete('cascade');
            $table->foreignId('kichco_id')->constrained('kichco')->onDelete('cascade');
            $table->foreignId('mausac_id')->constrained('mausac')->onDelete('cascade');
            
            $table->integer('so_luong_ton')->default(0); // Quản lý tồn kho tại đây
            $table->string('sku')->nullable(); // Mã kho (Stock Keeping Unit)
            
            // Đảm bảo không có 2 dòng trùng nhau về (Sản phẩm + Size + Màu)
            $table->unique(['sanpham_id', 'kichco_id', 'mausac_id'], 'bien_the_unique'); 
            
            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bienthesanpham');
    }
};
