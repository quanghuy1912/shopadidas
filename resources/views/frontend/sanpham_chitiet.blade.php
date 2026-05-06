@extends('layouts.frontend')

@section('title', $sanpham->ten_san_pham)

@php
    $resolveImage = function ($rawPath, $fallback) {
        $rawPath = trim((string) $rawPath);
        if ($rawPath === '') {
            return $fallback;
        }

        $normalized = ltrim($rawPath, '/\\');
        if (str_starts_with($normalized, 'public/')) {
            $normalized = preg_replace('#^public/#', '', $normalized);
        }

        if (str_starts_with($normalized, 'uploads/')) {
            $storagePath = substr($normalized, strlen('uploads/'));
            if (file_exists(storage_path('app/public/' . $storagePath))) {
                return asset('public/storage/' . $storagePath);
            }
        }

        if (file_exists(public_path($normalized))) {
            return asset('public/' . $normalized);
        }

        return $fallback;
    };

    $mainImageSrc = $resolveImage($sanpham->hinh_anh ?? '', asset('public/img/product/details/product-1.jpg'));
    $variants = $sanpham->BienTheSanPham->sortBy([['mausac_id', 'asc'], ['kichco_id', 'asc']])->values();
    $sizes = $variants->unique('kichco_id')->values();
    $colors = $variants->unique('mausac_id')->values();
    $firstAvailableVariant = $variants->firstWhere('so_luong_ton', '>', 0) ?? $variants->first();
    $totalStock = (int) $variants->sum('so_luong_ton');
    $subject = $sanpham->doi_tuong ? ucfirst(str_replace(['-', '_'], ' ', $sanpham->doi_tuong)) : 'Unisex';
   $brand = optional($sanpham->HangSanXuat)->ten_hang_san_xuat 
    ?? optional($sanpham->HangSanXuat)->tenhangsanxuat 
    ?? 'Shop Quần áo';
$categoryName = optional($sanpham->DanhMuc)->ten_danhmuc 
    ?? 'Sản phẩm';
$breadcrumbCategories = collect();
    $currentCategory = $sanpham->DanhMuc;
    while ($currentCategory) {
        $breadcrumbCategories->prepend($currentCategory);
        $currentCategory = $currentCategory->parent_id ? \App\Models\DanhMuc::find($currentCategory->parent_id) : null;
    }
    $description = trim((string) ($sanpham->mo_ta ?? ''));
    $formatColorName = function ($name) {
        $name = trim((string) $name);
        if ($name === '') {
           return 'Màu mặc định'; }

           $map = [
                'den' => 'Đen',
                'trang' => 'Trắng',
                'xam' => 'Xám',
                'xanhduong' => 'Xanh dương',
                'xanh duong' => 'Xanh dương',
                'xanhla' => 'Xanh lá',
                'xanh la' => 'Xanh lá',
                'do' => 'Đỏ',
                'vang' => 'Vàng',
                'cam' => 'Cam',
                'hong' => 'Hồng',
                'tim' => 'Tím',
                'nau' => 'Nâu',
];
        $key = \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($name));
        return $map[$key] ?? $name;
    };
    $galleryCards = [
    [
        'title' => 'Góc nhìn chọn đồ',
        'caption' => 'Thiết kế tập trung, lên form rõ ràng và hiển thị trực quan.'
    ],
    [
        'title' => 'Chi tiết chất liệu',
        'caption' => 'Bề mặt vải và đường may được nhấn mạnh bằng layout editorial.'
    ],
    [
        'title' => 'Cảm hứng phối đồ',
        'caption' => 'Phối hợp nhiều phong cách, dễ áp dụng trong đời sống hằng ngày.'
    ],
    [
        'title' => 'Phiên bản nổi bật',
        'caption' => 'Tập trung vào sản phẩm và trải nghiệm chọn size nhanh.'
    ],
];
    $variantJson = $variants->map(function ($bt) use ($formatColorName) {
        return [
    'kichco_id' => (int) $bt->kichco_id,
    'mausac_id' => (int) $bt->mausac_id,
    'so_luong' => (int) $bt->so_luong_ton,
    'size_name' => $bt->KichCo->ten_kich_co ?? $bt->KichCo->tenkichco ?? 'N/A',
    'color_name' => $formatColorName(
        $bt->MauSac->ten_mau 
        ?? $bt->MauSac->tenmausac 
        ?? 'Màu mặc định'
    ),
];
    })->values();
@endphp

@section('css')
<style>
    .product-detail-page {
        background: radial-gradient(circle at top left, rgba(0, 0, 0, 0.035), transparent 28%), linear-gradient(180deg, #f6f3ee 0%, #ffffff 24%, #ffffff 100%);
        padding: 24px 0 0;
    }
    .product-detail-shell {
        max-width: 1540px;
        margin: 0 auto;
        padding: 0 22px 72px;
    }
    .product-detail-topbar {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 10px;
        padding-bottom: 20px;
        border-bottom: 1px solid #d9d9d9;
        margin-bottom: 24px;
    }
    .product-detail-back,
    .product-detail-breadcrumb a,
    .product-detail-breadcrumb span {
        color: #222;
        font-size: 15px;
    }
    .product-detail-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        transition: opacity 0.2s ease;
    }
    .product-detail-back:hover,
    .product-detail-breadcrumb a:hover {
        opacity: 0.65;
    }
    .product-detail-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start;
        gap: 8px;
    }
    .product-detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(330px, 440px);
        gap: 28px;
        align-items: start;
    }
    .product-detail-gallery {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .product-gallery-card {
        position: relative;
        background: #f2efe9;
        min-height: 430px;
        overflow: hidden;
        border: 1px solid #e4dfd7;
    }
    .product-gallery-card--wide {
        grid-column: span 2;
        min-height: 620px;
    }
    .product-gallery-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s ease;
    }
    .product-gallery-card:hover img {
        transform: scale(1.04);
    }
    .product-gallery-overlay {
        position: absolute;
        inset: auto 0 0 0;
        padding: 22px;
        color: #fff;
        background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.72) 100%);
    }
    .product-gallery-kicker {
        display: inline-block;
        margin-bottom: 10px;
        padding: 5px 10px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }
    .product-gallery-overlay h3 {
        margin: 0 0 8px;
        font-family: 'Oswald', sans-serif;
        font-size: 28px;
        line-height: 1.15;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .product-gallery-overlay p {
        margin: 0;
        max-width: 440px;
        font-size: 15px;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.9);
    }
    .product-story-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 32px;
        background: linear-gradient(145deg, #161616 0%, #303030 100%);
        color: #fff;
        border: 1px solid #161616;
        min-height: 430px;
    }
    .product-story-card__eyebrow {
        display: block;
        margin-bottom: 14px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #d5d5d5;
    }
    .product-story-card h3 {
        margin: 0 0 16px;
        font-family: 'Oswald', sans-serif;
        font-size: 44px;
        line-height: 1;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .product-story-card p {
        margin: 0;
        color: rgba(255, 255, 255, 0.84);
        font-size: 15px;
        line-height: 1.8;
    }
    .product-story-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 28px;
    }
    .product-story-meta div {
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.18);
    }
    .product-story-meta strong {
        display: block;
        margin-bottom: 4px;
        font-size: 22px;
        font-family: 'Oswald', sans-serif;
        letter-spacing: 0.06em;
    }
    .product-story-meta span {
        color: rgba(255, 255, 255, 0.72);
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
    .product-buybox {
        position: sticky;
        top: 24px;
        background: #fff;
        border: 1px solid #dcdcdc;
        padding: 28px;
    }
    .product-buybox__meta {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
    }
    .product-buybox__path {
        font-size: 15px;
        color: #1f1f1f;
    }
    .product-buybox__rating {
        text-align: right;
        white-space: nowrap;
        font-size: 14px;
        color: #111;
    }
    .product-buybox__badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 6px 10px;
        background: #f0f2f5;
        color: #111;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .product-buybox__title {
        margin: 0 0 12px;
        font-family: 'Oswald', sans-serif;
        font-size: 42px;
        line-height: 1.03;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #111;
    }
    .product-buybox__price {
        font-size: 34px;
        font-weight: 800;
        color: #111;
        margin-bottom: 18px;
    }
    .product-option-group {
        margin-bottom: 24px;
    }
    .product-option-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        gap: 12px;
    }
    .product-option-header strong {
        font-size: 22px;
        font-family: 'Oswald', sans-serif;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #111;
    }
    .product-option-value {
        font-size: 14px;
        color: #555;
    }
    .variant-input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .size-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
    }
    .size-grid > div,
    .color-grid > div {
        min-width: 0;
    }
    .size-chip,
    .color-chip {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        border: 1px solid #d9d9d9;
        background: #f3f4f6;
        color: #111;
        cursor: pointer;
        transition: all 0.2s ease;
        box-sizing: border-box;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .size-chip {
        min-height: 48px;
        padding: 0 10px;
        font-weight: 700;
        font-size: 15px;
        line-height: 1;
    }
    .size-chip:hover,
    .color-chip:hover {
        border-color: #111;
        background: #fff;
    }
    .variant-input:checked + .size-chip,
    .variant-input:checked + .color-chip {
        background: #111;
        color: #fff;
        border-color: #111;
    }
    .size-chip.is-disabled,
    .color-chip.is-disabled {
        opacity: 0.35;
        cursor: not-allowed;
        text-decoration: line-through;
        background: #f0f0f0;
    }
    .size-guide-link {
        display: inline-block;
        margin-top: 10px;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        text-decoration: underline;
    }
    .product-size-stock-inline {
        display: block;
        margin-top: 10px;
        color: #111;
        font-size: 18px;
        line-height: 1.5;
    }
    .color-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .color-chip {
        justify-content: flex-start;
        min-height: 52px;
        padding: 0 14px;
        gap: 12px;
        font-weight: 700;
        font-size: 14px;
    }
    .color-chip span:last-child {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .color-chip__swatch {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 1px solid rgba(0, 0, 0, 0.25);
        flex-shrink: 0;
    }
    .product-stock-card {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        margin-bottom: 20px;
        border: 1px solid #111;
        background: #fbfbfb;
        font-size: 15px;
        line-height: 1.7;
        color: #222;
    }
    .product-stock-card i {
        font-size: 18px;
        margin-top: 2px;
    }
    .product-actions {
        display: grid;
        grid-template-columns: 1fr 64px;
        gap: 12px;
        margin-bottom: 24px;
    }
    .product-add-cart {
        border: 0;
        background: #111;
        color: #fff;
        min-height: 62px;
        font-size: 24px;
        font-family: 'Oswald', sans-serif;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        transition: opacity 0.2s ease;
    }
    .product-add-cart:hover {
        opacity: 0.9;
    }
    .product-add-cart[disabled] {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .product-wishlist {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #111;
        min-height: 62px;
        font-size: 24px;
        color: #111;
    }
    .product-perks {
        display: grid;
        gap: 14px;
        padding-top: 22px;
        border-top: 1px solid #e1e1e1;
    }
    .product-perk {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #242424;
    }
    .product-perk i {
        font-size: 18px;
        margin-top: 3px;
    }
    .product-perk strong {
        display: block;
        margin-bottom: 2px;
        font-size: 14px;
        font-weight: 800;
    }
    .product-perk span {
        font-size: 14px;
        color: #666;
    }
    .product-accordion-block {
        margin-top: 32px;
        background: #fff;
        border: 1px solid #e5e5e5;
        padding: 0 28px;
    }
    .product-accordion-item {
        border-bottom: 1px solid #e6e6e6;
    }
    .product-accordion-item:last-child {
        border-bottom: 0;
    }
    .product-accordion-item summary {
        list-style: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 26px 0;
        cursor: pointer;
    }
    .product-accordion-item summary::-webkit-details-marker {
        display: none;
    }
    .product-accordion-item summary strong {
        font-size: 16px;
        font-weight: 800;
        color: #111;
    }
    .product-accordion-item summary span {
        color: #222;
        font-size: 18px;
        transition: transform 0.2s ease;
    }
    .product-accordion-item[open] summary span {
        transform: rotate(180deg);
    }
    .product-accordion-content {
        padding: 0 0 24px;
        color: #555;
        font-size: 15px;
        line-height: 1.8;
    }
    .product-accordion-content ul {
        margin: 0;
        padding-left: 18px;
        list-style: disc;
    }
    .product-style-block {
        margin-top: 42px;
        padding: 8px 0 0;
    }
    .product-style-block h2 {
        margin: 0 0 18px;
        font-family: 'Oswald', sans-serif;
        font-size: 54px;
        line-height: 1;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #111;
    }
    .product-style-block p {
        max-width: 760px;
        margin: 0 0 28px;
        color: #4f4f4f;
        font-size: 16px;
        line-height: 1.8;
    }
    .product-style-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }
    .product-style-thumb {
        background: #f2efe9;
        border: 1px solid #e7e0d8;
        overflow: hidden;
        min-height: 220px;
    }
    .product-style-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .product-related-section {
        padding: 0 0 80px;
        background: #fff;
    }
    .product-related-head {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
    }
    .product-related-head h3 {
        margin: 0;
        font-family: 'Oswald', sans-serif;
        font-size: 42px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .product-related-head p {
        margin: 0;
        color: #666;
        font-size: 15px;
    }
    .product-related-section .product__item__pic {
        height: 320px;
        background-color: #f5f5f5;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    .product-related-section .product__item__text span {
        display: block;
        margin-top: 4px;
        color: #666;
        line-height: 1.5;
    }
    .product-related-section .product__item__text .product-related-colors {
        margin-top: 6px;
    }
    .cart-added-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9998;
        display: none;
    }
    .cart-added-overlay.is-open {
        display: block;
    }
    .cart-added-modal {
        position: fixed;
        inset: 50% auto auto 50%;
        transform: translate(-50%, -50%);
        width: min(950px, calc(100vw - 32px));
        background: #fff;
        z-index: 9999;
        display: none;
        border: 1px solid #111;
        box-shadow: 0 22px 60px rgba(0, 0, 0, 0.24);
    }
    .cart-added-modal.is-open {
        display: block;
    }
    .cart-added-modal__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 22px 22px 10px;
    }
    .cart-added-modal__header h3 {
        margin: 0;
        font-family: 'Oswald', sans-serif;
        font-size: 44px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .cart-added-modal__close {
        width: 48px;
        height: 48px;
        border: 1px solid #111;
        background: #fff;
        font-size: 24px;
        line-height: 1;
    }
    .cart-added-modal__body {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 430px;
        gap: 26px;
        padding: 14px 22px 28px;
    }
    .cart-added-product {
        display: grid;
        grid-template-columns: 176px minmax(0, 1fr);
        gap: 22px;
        padding-right: 26px;
        border-right: 1px solid #111;
    }
    .cart-added-product__image {
        background: #f3f3f3;
        min-height: 176px;
    }
    .cart-added-product__image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .cart-added-product__info h4 {
        margin: 0 0 8px;
        font-size: 18px;
        line-height: 1.45;
    }
    .cart-added-product__price {
        display: block;
        margin-bottom: 10px;
        font-size: 18px;
        font-weight: 700;
    }
    .cart-added-product__meta {
        display: block;
        font-size: 16px;
        line-height: 1.6;
    }
    .cart-added-summary h4 {
        margin: 0 0 10px;
        font-family: 'Oswald', sans-serif;
        font-size: 28px;
        text-transform: uppercase;
    }
    .cart-added-summary__line {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 16px;
        font-size: 16px;
        margin-bottom: 6px;
    }
    .cart-added-summary__total {
        border-top: 1px solid #d8d8d8;
        margin-top: 10px;
        padding-top: 10px;
        font-weight: 700;
        font-size: 18px;
    }
    .cart-added-summary__note {
        margin-top: 4px;
        font-size: 14px;
        color: #555;
    }
    .cart-added-summary__button {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        margin-top: 18px;
        padding: 16px 18px;
        border: 1px solid #111;
        color: #111;
        font-size: 16px;
        font-weight: 700;
        background: #fff;
    }
    .product-add-cart.is-added {
        background: #111;
        color: #fff;
    }
    @media (max-width: 991.98px) {
        .cart-added-modal__body {
            grid-template-columns: 1fr;
        }
        .cart-added-product {
            border-right: 0;
            padding-right: 0;
            border-bottom: 1px solid #111;
            padding-bottom: 18px;
        }
    }
    @media (max-width: 767.98px) {
        .cart-added-modal__header h3 {
            font-size: 30px;
        }
        .cart-added-product {
            grid-template-columns: 120px minmax(0, 1fr);
            gap: 14px;
        }
    }
    .product-related-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }
    .product-related-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .product-related-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(0, 0, 0, 0.08);
    }
    .product-related-card__thumb {
        display: block;
        background: #f4f4f4;
        aspect-ratio: 1 / 1.1;
        overflow: hidden;
    }
    .product-related-card__thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .product-related-card:hover .product-related-card__thumb img {
        transform: scale(1.04);
    }
    .product-related-card__body {
        padding: 18px;
    }
    .product-related-card__category {
        display: inline-block;
        margin-bottom: 8px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #777;
    }
    .product-related-card__title {
        margin: 0 0 10px;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.5;
        color: #111;
    }
    .product-related-card__price {
        margin-bottom: 12px;
        font-size: 22px;
        font-weight: 800;
        color: #111;
    }
    .product-related-card__link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #111;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    @media (max-width: 1199px) {
        .product-detail-layout {
            grid-template-columns: 1fr;
        }
        .product-buybox {
            position: static;
        }
        .product-related-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 767px) {
        .product-detail-shell {
            padding: 0 14px 48px;
        }
        .product-detail-breadcrumb {
            justify-content: flex-start;
        }
        .product-detail-gallery,
        .product-style-grid,
        .product-related-grid,
        .size-grid,
        .color-grid,
        .product-actions,
        .product-story-meta {
            grid-template-columns: 1fr;
        }
        .product-gallery-card,
        .product-story-card,
        .product-gallery-card--wide {
            min-height: 340px;
        }
        .product-buybox {
            padding: 22px 18px;
        }
        .product-buybox__title,
        .product-style-block h2,
        .product-related-head h3 {
            font-size: 34px;
        }
        .product-buybox__price {
            font-size: 28px;
        }
        .size-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .color-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<section class="product-detail-page">
    <div class="product-detail-shell">
        <div class="product-detail-topbar">
            <div class="product-detail-breadcrumb">
                <a href="{{ url()->previous() }}" class="product-detail-back">
                    <i class="fa fa-arrow-left"></i>
                    <span>Trở lại</span>
                </a>
                <span>/</span>
                <a href="{{ route('frontend.home') }}">Trang chủ</a>
                @foreach($breadcrumbCategories as $breadcrumbCategory)
                    <span>/</span>
                    <a href="{{ route('frontend.sanpham.phanloai', $breadcrumbCategory->slug) }}">{{ $breadcrumbCategory->ten_danhmuc }}</a>
                @endforeach
            </div>
        </div>

        <div class="product-detail-layout">
            <div>
                <div class="product-detail-gallery">
                    <article class="product-gallery-card product-gallery-card--wide">
                        <img src="{{ $mainImageSrc }}" alt="{{ $sanpham->ten_san_pham }}">
                        <div class="product-gallery-overlay">
                            <span class="product-gallery-kicker">{{ $brand }}</span>
                            <h3>{{ $sanpham->ten_san_pham }}</h3>
                            <p>{{ $description !== '' ? \Illuminate\Support\Str::limit($description, 160) : 'Thiết kế tối giản, đường nét tinh tế và phù hợp nhiều hoàn cảnh sử dụng trong ngày.' }}</p>
                        </div>
                    </article>

                    @foreach($galleryCards as $index => $card)
                        @if($index < 2)
                            <article class="product-gallery-card">
                                <img src="{{ $mainImageSrc }}" alt="{{ $sanpham->ten_san_pham }} - {{ $card['title'] }}">
                                <div class="product-gallery-overlay">
                                    <span class="product-gallery-kicker">Look {{ $index + 1 }}</span>
                                    <h3>{{ $card['title'] }}</h3>
                                    <p>{{ $card['caption'] }}</p>
                                </div>
                            </article>
                        @endif
                    @endforeach

                    <article class="product-story-card">
    <div>
        <span class="product-story-card__eyebrow">Product Story</span>
        <h3>Hoàn thiện phong cách mới ngày</h3>
        <p>
            {{ $description !== '' 
                ? \Illuminate\Support\Str::limit($description, 220) 
                : 'Trang chi tiết được làm lại theo phong cách trình bày mạch lạc, rõ ràng và trực quan, giúp người dùng tập trung vào hình ảnh sản phẩm, chuyển đổi nhanh và dễ dàng.' 
            }}
        </p>
    </div>

    <div class="product-story-meta">
        <div>
            <strong>{{ $sizes->count() }}</strong>
            <span>Lựa chọn size</span>
        </div>

        <div>
            <strong>{{ $colors->count() }}</strong>
            <span>Màu sắc</span>
        </div>

        <div>
            <strong>{{ max($totalStock, 0) }}</strong>
            <span>Tồn kho hiện tại</span>
        </div>

        <div>
            <strong>{{ $subject }}</strong>
            <span>Đối tượng</span>
        </div>
    </div>
</article>

                    <article class="product-gallery-card">
    <img src="{{ $mainImageSrc }}" alt="{{ $sanpham->ten_san_pham }} - phối cảnh">
    <div class="product-gallery-overlay">
        <span class="product-gallery-kicker">Editorial</span>
        <h3>{{ $galleryCards[3]['title'] }}</h3>
        <p>{{ $galleryCards[3]['caption'] }}</p>
    </div>
</article>
</div>

<div class="product-accordion-block">
    <details class="product-accordion-item" open>
        <summary>
            <strong>Đánh giá</strong>
            <span><i class="fa fa-angle-down"></i></span>
        </summary>
        <div class="product-accordion-content">
            <p>
                Hiện trang chưa tích hợp module đánh giá riêng, nên phần này đang ưu tiên trình bày trạng thái sản phẩm và trải nghiệm chọn mua.
            </p>
            <p>
                Gợi ý cho đội ngũ bán hàng: sau này có thể bổ sung bảng đánh giá theo đơn hàng đã mua để tăng tính xác thực.
            </p>
        </div>
    </details>

    <details class="product-accordion-item">
        <summary>
            <strong>Kích cỡ và điều kiện</strong>
            <span><i class="fa fa-angle-down"></i></span>
        </summary>

    <div class="product-accordion-content">
    <div class="row">

        <!-- Cá»˜T TRÃ�I: áº¢NH -->
        <div class="col-md-6">
            <img src="{{ $mainImageSrc }}" 
                 alt="{{ $sanpham->ten_san_pham }}" 
                 style="width:100%;">
        </div>

        <!-- Cá»˜T PHáº¢I: TEXT -->
        <div class="col-md-6">
            <p>
                <strong>Đúng kích cỡ:</strong> 
                Chúng tôi khuyến nghị bạn nên đặt theo kích cỡ thông thường.
            </p>

            <div class="product-option-group">
                <span class="size-guide-link">Hướng dẫn chọn kích cỡ</span>
            </div>
        </div>

    </div>
</div>
</details>
                    <details class="product-accordion-item">
    <summary>
        <strong>Mô tả</strong>
        <span><i class="fa fa-angle-down"></i></span>
    </summary>
    <div class="product-accordion-content">
        @if($description !== '')
            <p>{!! nl2br(e($description)) !!}</p>
        @else
            <p>
                Sản phẩm hiện chưa có mô tả chi tiết từ quản trị.
                Bạn có thể bổ sung thêm chất liệu, kiểu dáng, hoàn cảnh sử dụng
                và cách phối đồ để trang thuyết phục hơn.
            </p>
        @endif
    </div>
</details>

<details class="product-accordion-item">
    <summary>
        <strong>ThÔng tin chi tiết</strong>
        <span><i class="fa fa-angle-down"></i></span>
    </summary>

                   <div class="product-accordion-content">
    <ul>
        <li><strong>Danh mục:</strong> {{ $categoryName }}</li>

        <li><strong>Mã sản phẩm:</strong> {{ $sanpham->id ?? 'N/A' }}</li>

        <li>
            <strong>Màu sắc:</strong> 
            {{ $variants->pluck('MauSac.ten_mau')->unique()->implode(', ') }}
        </li>
    </ul>
</div>
</details>

<details class="product-accordion-item">
    <summary>
        <strong>Chăm sóc</strong>
        <span><i class="fa fa-angle-down"></i></span>
    </summary>
    <div class="product-accordion-content">
        <p>
            Giặt với màu tương tự, ưu tiên nước lạnh và tránh sấy nhiệt cao để giữ form váy tốt hơn.
            Nếu đây là áo in hoặc váy có co giãn, nên lần trái khi giặt.
        </p>
    </div>
</details>
</div>

<div class="product-style-block">
    <h2>Hoàn thiện phong cách mới mỗi ngày</h2>
   <p>
    Phần trình bày này giúp trang chi tiết nhìn giống một landing page sản phẩm thật hơn:
    có nhịp điệu thị giác, khoảng thở lớn và nhấn mạnh trải nghiệm chọn mua thay vì chỉ liệt kê thông tin.
</p>

    <div class="product-style-grid">
        <div class="product-style-thumb">
            <img src="{{ $mainImageSrc }}" alt="{{ $sanpham->ten_san_pham }} style 1">
        </div>
        <div class="product-style-thumb">
            <img src="{{ $mainImageSrc }}" alt="{{ $sanpham->ten_san_pham }} style 2">
        </div>
        <div class="product-style-thumb">
            <img src="{{ $mainImageSrc }}" alt="{{ $sanpham->ten_san_pham }} style 3">
        </div>
    </div>
</div>
            </div>

            <aside class="product-buybox">
    <div class="product-buybox__meta">
        <div class="product-buybox__path">
            {{ $subject }} • {{ $categoryName }}
        </div>

        <div class="product-buybox__rating">
            <div>
                5 
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
            </div>
            <small>(0 đánh giá)</small>
        </div>
    </div>

    <div class="product-buybox__badge">
        <i class="fa fa-circle" style="font-size: 9px;"></i>
        {{ $totalStock > 0 ? 'Còn hàng' : 'Tạm hết hàng' }}
    </div>

    <h1 class="product-buybox__title">
        {{ $sanpham->ten_san_pham }}
    </h1>

    <div class="product-buybox__price">
        {{ number_format($sanpham->don_gia) }}<u>đ</u>
    </div>

    <form action="{{ route('frontend.giohang.add') }}" method="POST" id="formGioHang">
        @csrf
        <input type="hidden" name="sanpham_id" value="{{ $sanpham->id }}">

        <div class="product-option-group">
            <div class="product-option-header">
                <strong>Màu sắc</strong>
                <span class="product-option-value" id="selectedColorName">
                    {{ $formatColorName(optional($firstAvailableVariant?->MauSac)->ten_mau ?? optional($firstAvailableVariant?->MauSac)->tenmausac ?? 'Chưa chọn') }}
                </span>
            </div>

            <div class="color-grid" id="colorOptions">
                @foreach($colors as $bt)
                    @php
                        $colorName = $formatColorName(
                            $bt->MauSac->ten_mau 
                            ?? $bt->MauSac->tenmausac 
                            ?? 'Màu mặc định'
                        );
                        $colorCode = $bt->MauSac->mausac_code ?? '#d9d9d9';
                    @endphp

                    <div>
                        <input 
                            class="variant-input js-color-input"
                            type="radio"
                            id="color-{{ $bt->mausac_id }}"
                            name="mausac_id"
                            value="{{ $bt->mausac_id }}"
                            {{ $firstAvailableVariant && $firstAvailableVariant->mausac_id == $bt->mausac_id ? 'checked' : '' }}
                        >

                        <label class="color-chip" for="color-{{ $bt->mausac_id }}">
                            <span class="color-chip__swatch" style="background-color: {{ $colorCode }}"></span>
                            <span>{{ $colorName }}</span>
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

                    <input type="hidden" name="qty" value="1">

<div class="product-option-group">
    <div class="product-option-header">
        <strong>Kích cỡ</strong>
        <span class="product-option-value" id="selectedSizeName">
            {{ optional($firstAvailableVariant?->KichCo)->ten_kich_co ?? optional($firstAvailableVariant?->KichCo)->tenkichco ?? 'Chưa chọn' }}
        </span>
    </div>

    <div class="size-grid" id="sizeOptions">
        @foreach($sizes as $bt)
            @php 
                $sizeName = $bt->KichCo->ten_kich_co ?? $bt->KichCo->tenkichco ?? 'N/A'; 
            @endphp
            <div>
                <input class="variant-input js-size-input" 
                       type="radio" 
                       id="size-{{ $bt->kichco_id }}" 
                       name="kichco_id" 
                       value="{{ $bt->kichco_id }}"
                       {{ $firstAvailableVariant && $firstAvailableVariant->kichco_id == $bt->kichco_id ? 'checked' : '' }}>

                <label class="size-chip" for="size-{{ $bt->kichco_id }}">
                    {{ $sizeName }}
                </label>
            </div>
        @endforeach
    </div>

    <!-- cáº£nh bÃ¡o sáº¯p háº¿t hÃ ng -->
   <span class="product-size-stock-inline" id="stockInlineText"
    style="{{ $firstAvailableVariant && $firstAvailableVariant->so_luong_ton > 0 && $firstAvailableVariant->so_luong_ton <= 2 ? '' : 'display:none;' }}">
    
    {{ $firstAvailableVariant && $firstAvailableVariant->so_luong_ton > 0 && $firstAvailableVariant->so_luong_ton <= 2
        ? 'Chỉ còn ' . $firstAvailableVariant->so_luong_ton . ' sản phẩm'
        : '' }}  
</span>

    <span class="size-guide-link">Hướng dẫn chọn kích cỡ</span>
</div>

<div class="product-stock-card" id="stockMessage">
    <i class="fa fa-info-circle"></i>
    <div>
        <strong id="stockLabel">Đúng kích cỡ.</strong>
        <span id="stockText">
            {{ $firstAvailableVariant && $firstAvailableVariant->so_luong_ton > 0 
                ? 'Chúng tôi khuyến nghị bạn nên đặt theo kích cỡ thông thường.' 
                : 'Vui lòng chọn đầy đủ biến thể để kiểm tra tồn kho.' }}
        </span>
    </div>
</div>

<div class="product-actions">
    <button type="submit" 
            class="product-add-cart" 
            id="addToCartButton"
            {{ $totalStock <= 0 ? 'disabled' : '' }}>
        Thêm vào giỏ hàng
    </button>

    <a href="javascript:void(0)" class="product-wishlist" aria-label="Yêu thích">
        <i class="fa fa-heart-o"></i>
    </a>
</div>

                <div class="product-perks">
    <div class="product-perk">
        <i class="fa fa-gift"></i>
        <div>
            <strong>Tăng trải nghiệm chọn biến thể rõ ràng</strong>
            <span>Phần size, màu và tồn kho được tách riêng để người dùng thao tác nhanh hơn.</span>
        </div>
    </div>

    <div class="product-perk">
        <i class="fa fa-truck"></i>
        <div>
            <strong>Giữ nguyên luồng thêm giỏ hàng của project</strong>
            <span>Trang mới vẫn submit đúng route hiện tại của Laravel để không ảnh hưởng chức năng mua hàng.</span>
        </div>
    </div>

    <div class="product-perk">
        <i class="fa fa-refresh"></i>
        <div>
            <strong>Dễ mở rộng cho giai đoạn sau</strong>
            <span>Sau này có thể bổ sung gallery nhiều ảnh, review thật, mã SKU và size guide popup.</span>
        </div>
    </div>
</div>
</form>
            </aside>
        </div>
    </div>
</section>

<section class="product-related-section">
    <div class="product-detail-shell">
        <div class="product-related-head">
            <div>
                <h3>Sản phẩm liên quan</h3>
            </div>
        </div>

        <div class="row product__filter">
    @foreach($sanpham_lienquan as $sp)

    @php
        $imageSrc = $resolveImage($sp->hinh_anh ?? '', asset('public/img/product/product-1.jpg'));

        $productDetailUrl = route('frontend.sanpham.chitiet', [
            'tenloai_slug' => $sp->DanhMuc->slug,
            'tensanpham_slug' => $sp->slug
        ]);
    @endphp

    <div class="col-lg-3 col-md-6 col-sm-6 mix related">
        <div class="product__item">
            <a href="{{ $productDetailUrl }}" style="display:block;">
                <div class="product__item__pic set-bg"
                     data-setbg="{{ $imageSrc }}"
                     style="background-image: url('{{ $imageSrc }}');">
                </div>
            </a>
            <div class="product__item__text">
    <h5>{{ number_format($sp->don_gia) }}₫</h5>
    <br>
    <h6>
        <a href="{{ $productDetailUrl }}" style="color: inherit;">
            {{ $sp->ten_san_pham }}
        </a>
    </h6>
    <span>{{ $sp->DanhMuc->ten_danhmuc ?? 'N/A' }}</span>

    @if($sp->BienTheSanPham->pluck('mausac_id')->unique()->count() >= 2)
        <span class="product-related-colors">
            {{ $sp->BienTheSanPham->pluck('mausac_id')->unique()->count() }} màu
        </span>
    @endif
</div>

        </div>
    </div>

    @endforeach
</div>
    </div>
</section>

@php
    $addedToCart = session('added_to_cart');
    $addedToCartImage = $addedToCart ? $resolveImage($addedToCart['image'] ?? '', asset('public/img/product/product-1.jpg')) : null;
@endphp

<div class="cart-added-overlay" id="cartAddedOverlay"></div>

<div class="cart-added-modal" id="cartAddedModal" aria-hidden="true">
    <div class="cart-added-modal__header">
        <h3>Đã thêm vào giỏ!</h3>
        <button type="button" class="cart-added-modal__close" id="cartAddedClose" aria-label="Đóng">×</button>
    </div>

    <div class="cart-added-modal__body">
        <div class="cart-added-product">
            <div class="cart-added-product__image">
                <img id="cartAddedImage"
                     src="{{ $addedToCartImage ?? asset('public/img/product/product-1.jpg') }}"
                     alt="{{ $addedToCart['name'] ?? 'Sản phẩm' }}">
            </div>

            <div class="cart-added-product__info">
                <h4 id="cartAddedName">{{ $addedToCart['name'] ?? '' }}</h4>

                <span class="cart-added-product__price" id="cartAddedPrice">
                    {{ $addedToCart['price'] ?? '' }}
                </span>

                <span class="cart-added-product__meta" id="cartAddedColor">
                    Màu: {{ $addedToCart['color'] ?? 'N/A' }}
                </span>

                <span class="cart-added-product__meta" id="cartAddedSize">
                    Kích cỡ: {{ $addedToCart['size'] ?? 'N/A' }}
                </span>

                <span class="cart-added-product__meta" id="cartAddedQty">
                    Số lượng: {{ $addedToCart['qty'] ?? 1 }}
                </span>
            </div>
        </div>
        <div class="cart-added-summary">
            <h4>Giá trị giỏ hàng</h4>
            <div class="cart-added-summary__line">
                <span id="cartAddedCount">{{ $addedToCart['cart_count'] ?? 0 }} mặt hàng</span>
            </div>
            <div class="cart-added-summary__line">
                <span>Tổng Giá Trị Sản Phẩm:</span>
                <strong id="cartAddedTotal">{{ $addedToCart['cart_total'] ?? '0₫' }}</strong>
            </div>
            <div class="cart-added-summary__line">
                <span>Phí Giao Hàng:</span>
                <strong>Miễn phí</strong>
            </div>
            <div class="cart-added-summary__line cart-added-summary__total">
                <span>Tổng cộng:</span>
                <strong id="cartAddedGrandTotal">{{ $addedToCart['cart_total'] ?? '0₫' }}</strong>
            </div>
            <div class="cart-added-summary__note">(Da bao gom thue)</div>
            <a href="{{ route('frontend.giohang') }}" class="cart-added-summary__button">
                <span>Xem lại giỏ hàng</span>
                <span>→</span>
            </a>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formGioHang');
    if (!form) return;

    const btData = @json($variantJson);

    const sizeInputs = Array.from(document.querySelectorAll('.js-size-input'));
    const colorInputs = Array.from(document.querySelectorAll('.js-color-input'));
    const stockLabel = document.getElementById('stockLabel');
    const stockText = document.getElementById('stockText');
    const stockInlineText = document.getElementById('stockInlineText');
    const selectedSizeName = document.getElementById('selectedSizeName');
    const selectedColorName = document.getElementById('selectedColorName');
    const addToCartButton = document.getElementById('addToCartButton');
    const cartAddedModal = document.getElementById('cartAddedModal');
    const cartAddedOverlay = document.getElementById('cartAddedOverlay');
    const cartAddedClose = document.getElementById('cartAddedClose');
    const cartAddedImage = document.getElementById('cartAddedImage');
    const cartAddedName = document.getElementById('cartAddedName');
    const cartAddedPrice = document.getElementById('cartAddedPrice');
    const cartAddedColor = document.getElementById('cartAddedColor');
    const cartAddedSize = document.getElementById('cartAddedSize');
    const cartAddedQty = document.getElementById('cartAddedQty');
    const cartAddedCount = document.getElementById('cartAddedCount');
    const cartAddedTotal = document.getElementById('cartAddedTotal');
    const cartAddedGrandTotal = document.getElementById('cartAddedGrandTotal');
    const hasAddedToCartFlash = @json((bool) $addedToCart);

    function resolveModalImage(rawPath) {
        const fallback = @json(asset('public/img/product/product-1.jpg'));
        const normalized = String(rawPath || '').replace(/^\/+/, '');
        if (!normalized) return fallback;
        if (/^https?:\/\//i.test(normalized)) return normalized;
        if (normalized.startsWith('public/')) {
            return "{{ asset('') }}" + normalized;
        }
        return "{{ asset('public') }}/" + normalized;
    }

    function fillCartAddedModal(data) {
        if (!data) return;
        if (cartAddedImage) cartAddedImage.src = resolveModalImage(data.image);
        if (cartAddedName) cartAddedName.textContent = data.name || '';
        if (cartAddedPrice) cartAddedPrice.textContent = data.price || '';
        if (cartAddedColor) cartAddedColor.textContent = 'Colour: ' + (data.color || 'N/A');
        if (cartAddedSize) cartAddedSize.textContent = 'Kích cỡ: ' + (data.size || 'N/A');
        if (cartAddedQty) cartAddedQty.textContent = 'Số lượng: ' + (data.qty || 1);
        if (cartAddedCount) cartAddedCount.textContent = (data.cart_count || 0) + ' mặt hàng';
        if (cartAddedTotal) cartAddedTotal.textContent = data.cart_total || '0₫';
        if (cartAddedGrandTotal) cartAddedGrandTotal.textContent = data.cart_total || '0₫';
    }

    function closeCartAddedModal() {
        if (!cartAddedModal || !cartAddedOverlay) return;
        cartAddedModal.classList.remove('is-open');
        cartAddedOverlay.classList.remove('is-open');
        cartAddedModal.setAttribute('aria-hidden', 'true');
        if (addToCartButton) {
            addToCartButton.textContent = 'Thêm vào giỏ hàng';
            addToCartButton.classList.remove('is-added');
        }
    }

    function openCartAddedModal() {
        if (!cartAddedModal || !cartAddedOverlay) return;
        cartAddedModal.classList.add('is-open');
        cartAddedOverlay.classList.add('is-open');
        cartAddedModal.setAttribute('aria-hidden', 'false');
        if (addToCartButton) {
            addToCartButton.textContent = 'Thêm vào giỏ hàng';
            addToCartButton.classList.add('is-added');
        }
    }

    function getCheckedValue(inputs) {
        const selected = inputs.find(input => input.checked);
        return selected ? parseInt(selected.value, 10) : null;
    }

    function findVariant() {
        const sizeId = getCheckedValue(sizeInputs);
        const colorId = getCheckedValue(colorInputs);
        if (sizeId === null || colorId === null) return null;
        return btData.find(item => item.kichco_id === sizeId && item.mausac_id === colorId) || null;
    }

    function updateSelectedLabels() {
        const selectedSize = sizeInputs.find(input => input.checked);
        const selectedColor = colorInputs.find(input => input.checked);
        if (selectedSize) {
            const label = document.querySelector('label[for="' + selectedSize.id + '"]');
            selectedSizeName.textContent = label ? label.textContent.trim() : 'Chọn kích cỡ';
        }
        if (selectedColor) {
            const label = document.querySelector('label[for="' + selectedColor.id + '"] span:last-child');
            selectedColorName.textContent = label ? label.textContent.trim() : 'Chọn màu sắc';
        }
    }
    function updateSizeAvailability() {
        const colorId = getCheckedValue(colorInputs);
        sizeInputs.forEach(input => {
            const label = document.querySelector('label[for="' + input.id + '"]');
            const matched = btData.find(item => item.kichco_id === parseInt(input.value, 10) && item.mausac_id === colorId);
            const available = !colorId || (matched && matched.so_luong > 0);
            input.disabled = !available;
            label.classList.toggle('is-disabled', !available);
            if (!available && input.checked) {
                input.checked = false;
            }
        });
        if (!sizeInputs.some(input => input.checked && !input.disabled)) {
            const firstAvailableSize = sizeInputs.find(input => !input.disabled);
            if (firstAvailableSize) firstAvailableSize.checked = true;
        }
    }

    function updateColorAvailability() {
        const sizeId = getCheckedValue(sizeInputs);
        colorInputs.forEach(input => {
            const label = document.querySelector('label[for="' + input.id + '"]');
            const matched = btData.find(item => item.mausac_id === parseInt(input.value, 10) && item.kichco_id === sizeId);
            const available = !sizeId || (matched && matched.so_luong > 0);
            input.disabled = !available;
            label.classList.toggle('is-disabled', !available);
            if (!available && input.checked) {
                input.checked = false;
            }
        });
        if (!colorInputs.some(input => input.checked && !input.disabled)) {
            const firstAvailableColor = colorInputs.find(input => !input.disabled);
            if (firstAvailableColor) firstAvailableColor.checked = true;
        }
    }

    function updateStockState() {
        const variant = findVariant();
        const qty = 1;
        updateSelectedLabels();

        if (!variant) {
            stockLabel.textContent = 'Chọn kích cỡ và màu sắc';
            stockText.textContent = 'Vui lòng chọn kích cỡ và màu sắc phù hợp.';
            stockInlineText.textContent = '';
            stockInlineText.style.display = 'none';
            addToCartButton.disabled = true;
            return;
        }

        if (variant.so_luong <= 0) {
            stockLabel.textContent = 'Tạm hết hàng';
            stockText.textContent = 'Sản phẩm này đang hết hàng.';
            stockInlineText.textContent = '';
            stockInlineText.style.display = 'none';
            addToCartButton.disabled = true;
            return;
        }

        stockLabel.textContent = 'Số lượng tồn kho';
        stockText.textContent = 'Sản phẩm còn lại ' + variant.so_luong + ' sản phẩm.';
        if (variant.so_luong <= 2) {
            stockInlineText.textContent = 'Chỉ còn ' + variant.so_luong + ' sản phẩm trong kho';
            stockInlineText.style.display = 'block';
        } else {
            stockInlineText.textContent = '';
            stockInlineText.style.display = 'none';
        }
        addToCartButton.disabled = qty > variant.so_luong;

        if (qty > variant.so_luong) {
            stockLabel.textContent = 'Số lượng yêu cầu vượt quá tồn kho.';
            stockText.textContent = 'Kho hàng hiện tại chỉ còn ' + variant.so_luong + ' sản phẩm.';
            if (variant.so_luong <= 2) {
                stockInlineText.textContent = 'Chỉ còn ' + variant.so_luong + ' sản phẩm trong kho';
                stockInlineText.style.display = 'block';
            } else {
                stockInlineText.textContent = '';
                stockInlineText.style.display = 'none';
            }
        }
    }

    function updateStockState() {
        const variant = findVariant();
        const qty = 1;
        updateSelectedLabels();

        if (stockLabel) {
            stockLabel.textContent = 'Đúng kích cỡ.';
        }

        if (stockText) {
            stockText.textContent = 'Chúng tôi khuyến nghị bạn nên đặt theo kích cỡ thông thường.';
        }

        if (!variant) {
            stockInlineText.textContent = '';
            stockInlineText.style.display = 'none';
            addToCartButton.disabled = true;
            return;
        }

        if (variant.so_luong <= 0) {
            stockInlineText.textContent = '';
            stockInlineText.style.display = 'none';
            addToCartButton.disabled = true;
            return;
        }

        if (variant.so_luong <= 2) {
            stockInlineText.textContent = 'Chỉ còn ' + variant.so_luong + ' sản phẩm trong kho';
            stockInlineText.style.display = 'block';
        } else {
            stockInlineText.textContent = '';
            stockInlineText.style.display = 'none';
        }

        addToCartButton.disabled = qty > variant.so_luong;
    }

    sizeInputs.forEach(input => {
        input.addEventListener('change', function () {
            updateColorAvailability();
            updateStockState();
        });
    });

    colorInputs.forEach(input => {
        input.addEventListener('change', function () {
            updateSizeAvailability();
            updateStockState();
        });
    });

    updateColorAvailability();
    updateSizeAvailability();
    updateStockState();

    if (hasAddedToCartFlash && cartAddedModal && cartAddedOverlay && cartAddedClose) {
        openCartAddedModal();
        cartAddedClose.addEventListener('click', closeCartAddedModal);
        cartAddedOverlay.addEventListener('click', closeCartAddedModal);
    } else if (cartAddedClose && cartAddedOverlay) {
        cartAddedClose.addEventListener('click', closeCartAddedModal);
        cartAddedOverlay.addEventListener('click', closeCartAddedModal);
    }

    form.addEventListener('submit', async function (e) {
        const variant = findVariant();
        const qty = 1;

        if (!getCheckedValue(sizeInputs)) {
            e.preventDefault();
            alert('Vui lòng chọn kích cỡ.');
            return;
        }
        if (!getCheckedValue(colorInputs)) {
            e.preventDefault();
            alert('Vui lòng chọn màu sắc.');
            return;
        }
        if (!variant) {
            e.preventDefault();
            alert('Biến thể bạn chọn hiện không khả dụng.');
            return;
        }
        if (qty > variant.so_luong) {
            e.preventDefault();
            alert('Số lượng trong kho không đủ, hiện còn ' + variant.so_luong + ' sản phẩm.');
            return;
        }

        e.preventDefault();

        try {
            addToCartButton.disabled = true;

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            });

            const data = await response.json();

           if (!response.ok || data.status !== 'success') {
    throw new Error(data.message || 'Không thể thêm sản phẩm vào giỏ hàng.');
}

fillCartAddedModal(data.added_to_cart || {});
openCartAddedModal();

} catch (error) {
    alert(error.message || 'Không thể thêm sản phẩm vào giỏ hàng.');
    closeCartAddedModal();
} finally {
    addToCartButton.disabled = false;
}
    });
});
</script>
@endsection
 
