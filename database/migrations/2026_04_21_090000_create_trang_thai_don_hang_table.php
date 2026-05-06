<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trang_thai_don_hang', function (Blueprint $table) {
            $table->id();
            $table->string('ten_trang_thai', 50);
            $table->string('ma', 50)->unique();
            $table->string('mo_ta', 255)->nullable();
            $table->timestamps();
            $table->engine = 'InnoDB';
        });

        $decode = static fn (string $value): string => json_decode('"' . $value . '"', true, 512, JSON_THROW_ON_ERROR);

        DB::table('trang_thai_don_hang')->insert([
            [
                'ten_trang_thai' => $decode('\u0043\u0068\u1edd\u0020\u0078\u00e1\u0063\u0020\u006e\u0068\u1ead\u006e'),
                'ma' => 'pending',
                'mo_ta' => $decode('\u0110\u01a1\u006e\u0020\u0068\u00e0\u006e\u0067\u0020\u006d\u1edb\u0069\u0020\u0074\u1ea1\u006f\u002c\u0020\u0063\u0068\u1edd\u0020\u0061\u0064\u006d\u0069\u006e\u0020\u0078\u00e1\u0063\u0020\u006e\u0068\u1ead\u006e'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_trang_thai' => $decode('\u0110\u00e3\u0020\u0078\u00e1\u0063\u0020\u006e\u0068\u1ead\u006e'),
                'ma' => 'confirmed',
                'mo_ta' => $decode('\u0110\u01a1\u006e\u0020\u0068\u00e0\u006e\u0067\u0020\u0111\u00e3\u0020\u0111\u01b0\u1ee3\u0063\u0020\u0078\u00e1\u0063\u0020\u006e\u0068\u1ead\u006e'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_trang_thai' => $decode('\u0110\u0061\u006e\u0067\u0020\u0067\u0069\u0061\u006f'),
                'ma' => 'shipping',
                'mo_ta' => $decode('\u0110\u01a1\u006e\u0020\u0068\u00e0\u006e\u0067\u0020\u0111\u0061\u006e\u0067\u0020\u0111\u01b0\u1ee3\u0063\u0020\u0076\u1ead\u006e\u0020\u0063\u0068\u0075\u0079\u1ec3\u006e'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_trang_thai' => $decode('\u0048\u006f\u00e0\u006e\u0020\u0074\u0068\u00e0\u006e\u0068'),
                'ma' => 'completed',
                'mo_ta' => $decode('\u0110\u01a1\u006e\u0020\u0068\u00e0\u006e\u0067\u0020\u0111\u00e3\u0020\u0067\u0069\u0061\u006f\u0020\u0074\u0068\u00e0\u006e\u0068\u0020\u0063\u00f4\u006e\u0067'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_trang_thai' => $decode('\u0110\u00e3\u0020\u0068\u1ee7\u0079'),
                'ma' => 'cancelled',
                'mo_ta' => $decode('\u0110\u01a1\u006e\u0020\u0068\u00e0\u006e\u0067\u0020\u0062\u1ecb\u0020\u0068\u1ee7\u0079'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trang_thai_don_hang');
    }
};
