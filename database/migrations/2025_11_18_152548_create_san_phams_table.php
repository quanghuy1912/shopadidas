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
        Schema::create('sanpham', function (Blueprint $table) {
            $table->id();
            $table->foreignId('danhmuc_id')->constrained('danhmuc')->onDelete('cascade'); // Khóa ngoại Danh mục
            $table->foreignId('hangsanxuat_id')->constrained('hangsanxuat')->onDelete('cascade'); // Khóa ngoại Hãng SX
            $table->string('ten_san_pham');
            $table->string('slug')->unique();
            $table->double('don_gia'); // Giá cơ bản
            $table->string('hinh_anh')->nullable();
            $table->text('mo_ta')->nullable();
            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sanpham');
    }
};
