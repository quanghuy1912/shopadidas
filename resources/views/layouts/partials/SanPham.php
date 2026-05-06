<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SanPham extends Model
{
    // ... (các properties cũ)

    public function getHinhAnhUrlAttribute()
    {
        if (empty($this->hinh_anh)) {
            return asset('public/img/noimage.png');
        }

        if (str_starts_with($this->hinh_anh, 'uploads/')) {
            return asset('public/storage/' . substr($this->hinh_anh, 8));
        }

        return asset('public/' . ltrim($this->hinh_anh, '/'));
    }
}