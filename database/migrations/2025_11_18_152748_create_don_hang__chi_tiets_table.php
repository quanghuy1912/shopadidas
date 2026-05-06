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
        Schema::create('donhangchitiet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donhang_id')->constrained('donhang')->onDelete('cascade');
            // Liên kết với biến thể để trừ tồn kho chính xác
            $table->foreignId('bienthesanpham_id')->constrained('bienthesanpham'); 
            
            $table->integer('so_luong_ban');
            $table->double('don_gia_ban'); // Giá tại thời điểm mua
            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donhangchitiet');
    }
};
