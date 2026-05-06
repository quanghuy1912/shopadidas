<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SanPham extends Model
{
    protected $table = 'sanpham';

    protected $fillable = [
        'danhmuc_id',
        'hangsanxuat_id',
        'ten_san_pham',
        'slug',
        'don_gia',
        'hinh_anh',
        'mo_ta', 
    ];
    public function DanhMuc(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'danhmuc_id', 'id');
    }

    public function HangSanXuat(): BelongsTo
    {
        return $this->belongsTo(HangSanXuat::class, 'hangsanxuat_id', 'id');
    }

    // Quan trọng: Sản phẩm có nhiều biến thể
    public function BienTheSanPham(): HasMany
    {
        return $this->hasMany(BienTheSanPham::class, 'sanpham_id', 'id');
    }
}