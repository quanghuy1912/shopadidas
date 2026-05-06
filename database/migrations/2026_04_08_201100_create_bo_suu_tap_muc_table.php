<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bo_suu_tap_muc', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bo_suu_tap_id')->constrained('bo_suu_tap')->cascadeOnDelete();
            $table->foreignId('danhmuc_id')->nullable()->constrained('danhmuc')->nullOnDelete();
            $table->string('ten_muc');
            $table->string('slug')->unique();
            $table->string('url_tuy_chon')->nullable();
            $table->unsignedInteger('thu_tu')->default(0);
            $table->boolean('kich_hoat')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bo_suu_tap_muc');
    }
};
