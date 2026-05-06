<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BienTheSanPham extends Model
{
    protected $table = 'bienthesanpham';
    
    protected $fillable = [
        'sanpham_id', 'kichco_id', 'mausac_id', 'so_luong_ton', 'sku', 'price_adjustment'
    ];

    public function SanPham(): BelongsTo
    {
        return $this->belongsTo(SanPham::class, 'sanpham_id', 'id');
    }

    public function KichCo(): BelongsTo
    {
        return $this->belongsTo(KichCo::class, 'kichco_id', 'id');
    }

    public function MauSac(): BelongsTo
    {
        return $this->belongsTo(MauSac::class, 'mausac_id', 'id');
    }
    
    // Khi bán hàng, ta bán "Biến thể" chứ không bán "Sản phẩm chung chung"
    public function DonHang_ChiTiet(): HasMany
    {
        return $this->hasMany(DonHang_ChiTiet::class, 'bienthesanpham_id', 'id');
    }
}