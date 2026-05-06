<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonHang extends Model
{
    protected $table = 'donhang'; // tên bảng

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'tinhtrangdonhang_id',
        'ho_ten_giao_hang',
        'dien_thoai_giao_hang',
        'dia_chi_giao_hang',
        'tong_tien',
    ];

    // Quan hệ: Đơn hàng thuộc về 1 khách hàng
    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Quan hệ: Một đơn hàng có nhiều chi tiết
    public function DonHang_ChiTiet(): HasMany
    {
        return $this->hasMany(DonHang_ChiTiet::class, 'donhang_id', 'id');
    }

    // Quan hệ: trạng thái đơn hàng
    public function TrangThaiDonHang(): BelongsTo
    {
        return $this->belongsTo(TrangThaiDonHang::class, 'tinhtrangdonhang_id', 'id');
    }
}
