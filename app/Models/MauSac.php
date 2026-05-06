<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MauSac extends Model
{
    protected $table = 'mausac';

    public function BienTheSanPham(): HasMany
    {
        return $this->hasMany(BienTheSanPham::class, 'mausac_id', 'id');
    }
}