<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoSuuTapMuc extends Model
{
    protected $table = 'bo_suu_tap_muc';

    protected $fillable = [
        'bo_suu_tap_id',
        'danhmuc_id',
        'ten_muc',
        'slug',
        'url_tuy_chon',
        'thu_tu',
        'kich_hoat',
    ];

    public function boSuuTap(): BelongsTo
    {
        return $this->belongsTo(BoSuuTap::class, 'bo_suu_tap_id');
    }

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'danhmuc_id');
    }
}
