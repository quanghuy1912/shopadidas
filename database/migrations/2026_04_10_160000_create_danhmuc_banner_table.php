<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('danhmuc_banner')) {
            Schema::create('danhmuc_banner', function (Blueprint $table) {
                $table->id();
                $table->foreignId('danhmuc_id')->constrained('danhmuc')->cascadeOnDelete();
                $table->string('tieu_de')->nullable();
                $table->string('mo_ta')->nullable();
                $table->string('link')->nullable();
                $table->string('hinh_anh');
                $table->unsignedInteger('thu_tu')->default(0);
                $table->boolean('kich_hoat')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('danhmuc_banner');
    }
};
