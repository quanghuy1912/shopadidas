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
        Schema::create('donhang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users'); // Khách hàng
            $table->foreignId('tinhtrang_id')->constrained('tinhtrang'); // Trạng thái đơn
            // Thêm khóa ngoại tới bảng mã giảm giá (Nullable vì không phải đơn nào cũng có mã)
            $table->foreignId('magiamgia_id')->nullable()->constrained('magiamgia');
            $table->string('dien_thoai_giao_hang', 20);
            $table->string('dia_chi_giao_hang');
            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donhang');
    }
};
