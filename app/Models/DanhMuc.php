<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DanhMuc extends Model
{
    protected $table = 'danhmuc';

    // 1. Danh mục con
    public function children(): HasMany
    {
        return $this->hasMany(DanhMuc::class, 'parent_id');
    }

    // 2. Danh mục cha
    public function parent(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'parent_id');
    }

    // 3. Sản phẩm thuộc danh mục
    public function SanPham(): HasMany
    {
        return $this->hasMany(SanPham::class, 'danhmuc_id', 'id');
    }

    public function banners(): HasMany
    {
        return $this->hasMany(DanhMucBanner::class, 'danhmuc_id', 'id');
    }
}
