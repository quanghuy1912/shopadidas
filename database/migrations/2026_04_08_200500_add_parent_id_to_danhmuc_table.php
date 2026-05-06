<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('danhmuc', 'parent_id')) {
            Schema::table('danhmuc', function (Blueprint $table) {
                $table->foreignId('parent_id')
                    ->nullable()
                    ->after('slug')
                    ->constrained('danhmuc')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('danhmuc', 'parent_id')) {
            Schema::table('danhmuc', function (Blueprint $table) {
                $table->dropConstrainedForeignId('parent_id');
            });
        }
    }
};
