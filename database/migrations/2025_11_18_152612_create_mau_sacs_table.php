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
        Schema::create('mausac', function (Blueprint $table) {
            $table->id();
            $table->string('ten_mau', 50)->unique(); // Ví dụ: Đỏ, Xanh...
            $table->string('ma_mau', 20)->nullable(); // Ví dụ: #FF0000
            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mausac');
    }
};
