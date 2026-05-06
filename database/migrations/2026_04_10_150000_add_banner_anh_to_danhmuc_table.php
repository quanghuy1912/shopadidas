<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('danhmuc', 'banner_anh')) {
            Schema::table('danhmuc', function (Blueprint $table) {
                $table->string('banner_anh')->nullable()->after('parent_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('danhmuc', 'banner_anh')) {
            Schema::table('danhmuc', function (Blueprint $table) {
                $table->dropColumn('banner_anh');
            });
        }
    }
};
