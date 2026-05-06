<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bo_suu_tap', function (Blueprint $table) {
            $table->id();
            $table->string('nhom_menu', 50);
            $table->string('ten_bo_suu_tap');
            $table->string('slug')->unique();
            $table->text('mo_ta')->nullable();
            $table->unsignedInteger('thu_tu')->default(0);
            $table->boolean('kich_hoat')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bo_suu_tap');
    }
};
