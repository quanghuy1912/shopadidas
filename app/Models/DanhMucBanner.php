<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DanhMucBanner extends Model
{
    protected $table = 'danhmuc_banner';

    protected $fillable = [
        'danhmuc_id',
        'tieu_de',
        'mo_ta',
        'link',
        'hinh_anh',
        'thu_tu',
        'kich_hoat',
    ];

    protected $casts = [
        'kich_hoat' => 'boolean',
    ];

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'danhmuc_id');
    }
}
