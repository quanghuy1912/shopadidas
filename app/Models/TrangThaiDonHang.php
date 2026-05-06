<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrangThaiDonHang extends Model
{
    protected $table = 'trang_thai_don_hang';

    protected $fillable = [
        'ten_trang_thai',
        'ma',
        'mo_ta',
    ];

    // Quan hệ: Một trạng thái có nhiều đơn hàng
    public function DonHang(): HasMany
    {
        return $this->hasMany(DonHang::class, 'tinhtrangdonhang_id', 'id');
    }
}