<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KichCo extends Model
{
    protected $table = 'kichco';

    public function BienTheSanPham(): HasMany
    {
        return $this->hasMany(BienTheSanPham::class, 'kichco_id', 'id');
    }
}