<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoSuuTap extends Model
{
    protected $table = 'bo_suu_tap';

    protected $fillable = [
        'id_danhmuc',
        'nhom_menu',
        'ten_bo_suu_tap',
        'slug',
        'mo_ta',
        'thu_tu',
        'kich_hoat',
    ];

    public function mucs(): HasMany
    {
        return $this->hasMany(BoSuuTapMuc::class, 'bo_suu_tap_id')->orderBy('thu_tu');
    }

    public function getMenuGroupAttribute(): ?string
    {
        $menuGroup = $this->getAttribute('nhom_menu');

        if (!empty($menuGroup)) {
            return $menuGroup;
        }

        $slug = (string) $this->getAttribute('slug');

        return match (true) {
            in_array($slug, ['giay-hang-moi-ve', 'trending-shoes', 'dong-giay-bieu-tuong'], true) => 'giay',
            str_starts_with($slug, 'nam-') => 'nam',
            str_starts_with($slug, 'nu-') => 'nu',
            str_starts_with($slug, 'tre-em-'), $slug === 'shop-the-teens-range' => 'tre-em',
            in_array($slug, ['originals', 'adidas-thuong-ngay', 'terrex', 'du-an-hop-tac'], true) => 'brands',
            default => null,
        };
    }
}
