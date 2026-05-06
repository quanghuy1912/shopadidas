<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonHang_ChiTiet extends Model
{
    protected $table = 'donhangchitiet';

    // Khai báo các cột được phép thêm dữ liệu (nếu chưa có)
    protected $fillable = [
        'donhang_id',
        'bienthesanpham_id',
        'soluongban',
        'dongiaban',
    ];
    
    public function DonHang(): BelongsTo
    {
        return $this->belongsTo(DonHang::class, 'donhang_id', 'id');
    }

    // Lưu ý: Liên kết với Biến Thể (Size/Màu cụ thể)
    public function BienTheSanPham(): BelongsTo
    {
        return $this->belongsTo(BienTheSanPham::class, 'bienthesanpham_id', 'id');
    }
}