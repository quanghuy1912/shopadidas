@extends('layouts.frontend')

@section('title', 'Cửa hàng')

@section('content')
<style>
    .shop.spad {
        padding-top: 0;
    }

    .shop-page-shell {
        padding-inline: 28px;
    }

    .shop-page-header {
        padding-top: 34px;
        margin-bottom: 28px;
    }

    .shop-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 22px;
        color: #111;
        font-size: 15px;
    }

    .shop-breadcrumb__back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 700;
        text-decoration: underline;
    }

    .shop-breadcrumb__sep {
        color: #666;
    }

    .shop-breadcrumb__link {
        color: #111;
        text-decoration: underline;
    }

    .shop-breadcrumb__current {
        color: #111;
    }

    .shop-page-title {
        margin: 0 0 22px;
        color: #111;
        font-size: clamp(30px, 4vw, 52px);
        font-weight: 800;
        letter-spacing: 0.08em;
        line-height: 1;
        text-transform: uppercase;
    }

    .shop-toolbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 28px;
        padding-bottom: 14px;
        border-bottom: 1px solid #d9d9d9;
        margin-bottom: 26px;
    }

    .shop-toolbar__left {
        flex: 1;
        min-width: 0;
    }

    .shop-toolbar--landing {
        display: block;
        padding-bottom: 0;
        border-bottom: 0;
        margin-bottom: 30px;
    }

    .shop-toolbar--landing .shop-toolbar__left {
        max-width: 700px;
    }

    .shop-toolbar--landing .shop-toolbar__search {
        max-width: 330px;
        margin-bottom: 18px;
    }

    .shop-toolbar--landing .shop-category-strip {
        gap: 28px;
        overflow: visible;
        flex-wrap: wrap;
        white-space: normal;
    }

    .shop-toolbar--landing .shop-category-pill {
        padding-bottom: 0;
        border-bottom: 0;
        font-size: 16px;
        font-weight: 500;
        letter-spacing: 0.01em;
    }

    .shop-toolbar--landing .shop-category-pill span {
        font-size: 11px;
        color: #8a8a8a;
    }

    .shop-toolbar__search {
        max-width: 360px;
        margin-bottom: 20px;
    }

    .shop__sidebar__search form {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .shop__sidebar__search input[type="text"] {
        width: 100%;
        border-radius: 999px;
        padding: 12px 20px;
        border: 1px solid #cfcfcf;
        transition: all 0.3s ease;
        color: #000;
    }

    .shop__sidebar__search input[type="text"]::placeholder {
        color: #888;
    }

    .shop__sidebar__search input[type="text"]:focus {
        outline: none;
        border-color: #111;
        box-shadow: 0 0 0 3px rgba(17, 17, 17, 0.08);
    }

    .shop__sidebar__search button {
        flex-shrink: 0;
        background: transparent;
        color: #111;
        padding: 8px 10px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .shop__sidebar__search button:hover {
        color: #000;
    }

    .shop-category-strip {
        display: flex;
        align-items: flex-end;
        gap: 24px;
        overflow-x: auto;
        overflow-y: hidden;
        white-space: nowrap;
        scrollbar-width: thin;
    }

    .shop-category-strip::-webkit-scrollbar {
        height: 6px;
    }

    .shop-category-strip::-webkit-scrollbar-thumb {
        background: #c7c7c7;
        border-radius: 999px;
    }

    .shop-category-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 0 12px;
        border-bottom: 2px solid transparent;
        color: #111;
        font-size: 15px;
        font-weight: 500;
        text-transform: uppercase;
        transition: border-color 0.2s ease, color 0.2s ease;
    }

    .shop-category-pill span {
        color: #7a7a7a;
        font-size: 12px;
    }

    .shop-category-pill:hover,
    .shop-category-pill.is-active {
        color: #111;
        border-bottom-color: #111;
    }

    .shop-toolbar__right {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-shrink: 0;
    }

    .shop-toolbar__count {
        margin: 0;
        color: #555;
        font-size: 14px;
        white-space: nowrap;
    }

    .shop__product__option {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: 0;
    }

    .shop__product__option__right {
        display: flex;
        align-items: center;
        gap: 12px;
        justify-content: flex-end;
    }

    .shop__product__option__right p {
        margin: 0;
        white-space: nowrap;
    }

    .shop-product-grid {
        margin-inline: -10px;
    }

    .shop-product-grid > [class*="col-"] {
        padding-inline: 10px;
    }

    .shop-product-grid .product__item {
        margin-bottom: 34px;
    }

    .shop-product-grid .product__item__pic {
        height: 430px;
        background-color: #f5f5f5;
    }

    .shop-product-grid .product__item__text h5 {
        margin-bottom: 8px;
        font-size: 18px;
        font-weight: 700;
    }

    .shop-product-grid .product__item__text h6 {
        margin-bottom: 6px;
        font-size: 16px;
        line-height: 1.4;
    }

    .shop-product-grid .product__item__text span {
        display: block;
        color: #666;
        font-size: 15px;
        line-height: 1.55;
    }

    .shop-empty-state {
        padding: 56px 0 72px;
        text-align: center;
        color: #555;
    }

    .shop-empty-state h3 {
        margin-bottom: 10px;
        color: #111;
        font-size: 24px;
        font-weight: 700;
    }

    .shop-quick-cats {
        padding: 28px 0 14px;
    }

    .shop-quick-cats .container-fluid {
        padding-inline: 0;
    }

    .shop-quick-cats .row {
        margin-inline: -4px;
    }

    .shop-quick-cats [class*="col-"] {
        padding-inline: 4px;
        margin-bottom: 8px;
    }

    .shop-quick-card {
        display: block;
        background: #eff2f5;
        color: #111;
        text-align: center;
        min-height: 236px;
        padding: 24px 34px 28px;
        border: 1px solid transparent;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .shop-quick-card:hover {
        color: #111;
        transform: translateY(-2px);
        border-color: #111;
    }

    .shop-quick-card__image {
        height: 160px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .shop-quick-card__image img {
        width: 92%;
        max-width: 92%;
        height: 92%;
        object-fit: contain;
        transform: scale(1.02);
        transform-origin: center center;
        display: block;
    }

    .shop-quick-card__label {
        margin: 0;
        color: #111;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .shop-landing-banners {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(280px, 1fr);
        gap: 20px;
        margin-bottom: 34px;
    }

    .shop-landing-banner {
        position: relative;
        overflow: hidden;
        background: #f3f3f3;
        min-height: 320px;
        border-radius: 24px;
    }

    .shop-landing-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .shop-landing-banner__content {
        position: absolute;
        inset: auto 0 0 0;
        padding: 28px;
        color: #fff;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.74) 100%);
    }

    .shop-landing-banner__content h3,
    .shop-landing-banner__content p {
        color: inherit;
    }

    .shop-landing-banner-stack {
        display: grid;
        gap: 20px;
    }

    .shop-landing-group {
        margin-bottom: 42px;
    }

    .shop-landing-group__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .shop-landing-group__header h2 {
        margin: 0;
        color: #111;
        font-size: 24px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .shop-landing-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .shop-landing-card {
        display: block;
        border-radius: 22px;
        overflow: hidden;
        background: #f6f6f6;
        color: #111;
    }

    .shop-landing-card__image {
        height: 260px;
        background: #ececec;
    }

    .shop-landing-card__image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .shop-landing-card__body {
        padding: 18px;
    }

    .shop-landing-card__body h3 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 700;
    }

    .shop-landing-card__body span {
        color: #666;
        font-size: 14px;
    }

    .shop-landing-featured {
        margin-top: 46px;
    }

    .shop-landing-featured__title {
        margin-bottom: 20px;
        color: #111;
        font-size: 24px;
        font-weight: 800;
        text-transform: uppercase;
    }

    @media (max-width: 1199.98px) {
        .shop-quick-card {
            min-height: 210px;
            padding: 22px 28px 24px;
        }

        .shop-quick-card__image {
            height: 140px;
        }

        .shop-landing-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .shop-product-grid .product__item__pic {
            height: 360px;
        }
    }

    @media (max-width: 991.98px) {
        .shop-toolbar--landing .shop-toolbar__left {
            max-width: none;
        }

        .shop-landing-banners {
            grid-template-columns: 1fr;
        }

        .shop-landing-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .shop-page-shell {
            padding-inline: 20px;
        }

        .shop-toolbar {
            flex-direction: column;
            align-items: flex-start;
        }

        .shop-toolbar__search {
            max-width: none;
        }

        .shop-toolbar__right {
            width: 100%;
            flex-wrap: wrap;
            justify-content: space-between;
        }
    }

    @media (max-width: 767.98px) {
        .shop-toolbar--landing .shop-toolbar__search {
            max-width: none;
            margin-bottom: 16px;
        }

        .shop-toolbar--landing .shop-category-strip {
            gap: 18px;
        }

        .shop-toolbar--landing .shop-category-pill {
            font-size: 14px;
        }

        .shop-quick-cats {
            padding-top: 8px;
        }

        .shop-quick-card {
            min-height: 170px;
            padding: 18px 18px 18px;
        }

        .shop-quick-card__image {
            height: 104px;
            margin-bottom: 14px;
        }

        .shop-quick-card__image img {
            width: 92%;
            max-width: 92%;
            height: 92%;
        }

        .shop-quick-card__label {
            font-size: 14px;
        }

        .shop-page-shell {
            padding-inline: 16px;
        }

        .shop-page-header {
            padding-top: 24px;
        }

        .shop-landing-grid {
            grid-template-columns: 1fr;
        }

        .shop-category-pill {
            font-size: 14px;
        }

        .shop-product-grid .product__item__pic {
            height: 260px;
        }

        .shop-toolbar__right {
            align-items: flex-start;
            gap: 12px;
        }

        .shop__product__option__right {
            justify-content: flex-start;
            flex-wrap: wrap;
        }
    }
</style>

@php
    $isCategoryLanding = $isCategoryLanding ?? false;
    $categoryBanners = $categoryBanners ?? collect();
    $childCategoryGroups = $childCategoryGroups ?? collect();
    $featuredProducts = $featuredProducts ?? collect();
    $categoryNavItems = ($categoryNavItems ?? collect())->isNotEmpty()
        ? $categoryNavItems
        : (($categoryTiles ?? collect())->isNotEmpty() ? $categoryTiles : $danhmuc);
    $showFrom = $sanpham->total() > 0 ? $sanpham->firstItem() : 0;
    $showTo = $sanpham->total() > 0 ? $sanpham->lastItem() : 0;
    $quickCategoryCards = collect();

    $resolveImage = function ($rawPath, $fallback = 'public/img/product/product-2.jpg') {
        $rawPath = trim((string) ($rawPath ?? ''));
        $imageSrc = asset($fallback);

        if ($rawPath === '') {
            return $imageSrc;
        }

        $basename = pathinfo($rawPath, PATHINFO_FILENAME);
        $bannerDirectory = public_path('img/banner/banner-sanpham');
        $bannerCandidates = array_filter([
            public_path('img/banner/banner-sanpham/' . ltrim($rawPath, '/\\')),
            $bannerDirectory . DIRECTORY_SEPARATOR . $basename . '.jpg',
            $bannerDirectory . DIRECTORY_SEPARATOR . $basename . '.jpeg',
            $bannerDirectory . DIRECTORY_SEPARATOR . $basename . '.png',
            $bannerDirectory . DIRECTORY_SEPARATOR . $basename . '.webp',
            $bannerDirectory . DIRECTORY_SEPARATOR . $basename . '.avif',
        ]);

        foreach ($bannerCandidates as $candidate) {
            if (file_exists($candidate)) {
                $relativeBannerPath = str_replace(public_path() . DIRECTORY_SEPARATOR, '', $candidate);
                return asset('public/' . str_replace(DIRECTORY_SEPARATOR, '/', $relativeBannerPath));
            }
        }

        $normalized = ltrim($rawPath, '/\\');
        if (str_starts_with($normalized, 'public/')) {
            $normalized = preg_replace('#^public/#', '', $normalized);
        }

        if (str_starts_with($normalized, 'uploads/')) {
            $storagePath = substr($normalized, strlen('uploads/'));
            $localFile = storage_path('app/public/' . $storagePath);
            if (file_exists($localFile)) {
                return asset('public/storage/' . $storagePath);
            }
        } else {
            $localFile = public_path($normalized);
            if (file_exists($localFile)) {
                return asset('public/' . $normalized);
            }
        }

        return $imageSrc;
    };

    if (($danhmucCurrent->slug ?? null) === 'nam') {
        $quickCategoryCards = collect([
            ['image' => 'public/img/banner/danhmucgiaynam.png', 'label' => 'SNEAKERS', 'slug' => 'nam-giay-originals'],
            ['image' => 'public/img/banner/danhmucaonam.png', 'label' => 'T-SHIRTS', 'slug' => 'nam-ao-thun-ao-polo-quan-ao'],
            ['image' => 'public/img/banner/danhmucjerseysnam.png', 'label' => 'JERSEY', 'slug' => 'nam-ao-jersey-quan-ao'],
            ['image' => 'public/img/banner/danhmucquannam.png', 'label' => 'PANT', 'slug' => 'nam-quan-quan-ao'],
        ]);
    }

    if (($danhmucCurrent->slug ?? null) === 'nu') {
        $quickCategoryCards = collect([
            ['image' => 'public/img/banner/danhmucgiaynam.png', 'label' => 'SNEAKERS', 'slug' => 'nu-giay-sneakers'],
            ['image' => 'public/img/banner/danhmucaonu.jpg', 'label' => 'T-SHIRTS', 'slug' => 'nu-ao-thun-croptop-quan-ao'],
            ['image' => 'public/img/banner/danhmucquannu.jpg', 'label' => 'PANT', 'slug' => 'nu-quan-quan-ao'],
            ['image' => 'public/img/banner/danhmucvaynu.jpg', 'label' => 'SKIRTS', 'slug' => 'nu-chan-vay-quan-ao'],
        ]);
    }
@endphp
<div class="header__promo-strip">
    <div class="container-custom header__promo-strip__inner">
        <span>Hyperboost Edge is here. Shop Now.</span>
        <a href="{{ route('frontend.sanpham') }}" aria-label="Xem thêm">→</a>
    </div>
</div>
<section class="shop spad">
    <div class="container-fluid shop-page-shell">
        @unless($isCategoryLanding)
            <div class="shop-page-header">
                <div class="shop-breadcrumb">
                    <a href="javascript:history.back()" class="shop-breadcrumb__back">← <span>Trở lại</span></a>
                    <span class="shop-breadcrumb__sep">/</span>
                    <a href="{{ route('frontend.home') }}" class="shop-breadcrumb__link">Trang Chủ</a>
                    @foreach(($breadcrumbs ?? collect()) as $crumb)
                        <span class="shop-breadcrumb__sep">/</span>
                        @if($loop->last)
                            <span class="shop-breadcrumb__current">{{ $crumb->ten_danhmuc }}</span>
                        @else
                            <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $crumb->slug]) }}" class="shop-breadcrumb__link">{{ $crumb->ten_danhmuc }}</a>
                        @endif
                    @endforeach
                </div>
                <h1 class="shop-page-title">{{ $pageTitle ?? 'Sản phẩm' }}</h1>
            </div>
        @endunless

        @if($isCategoryLanding)
            @if($categoryBanners->isNotEmpty())
                @php
                    $landingBanners = $categoryBanners->take(3)->values();
                @endphp
                <section class="banner">
                    <div class="container-fluid">
                        <div class="row m-0">
                            @foreach($landingBanners as $banner)
                                @php
                                    $bannerUrl = filled($banner->link) && strtolower($banner->link) !== 'null'
                                        ? $banner->link
                                        : route('frontend.sanpham.phanloai', ['tenloai_slug' => $danhmucCurrent->slug]);
                                @endphp
                                <div class="col-lg-4 col-md-4 col-12 p-0">
                                    <div class="banner__item">
                                        <div class="banner__item__pic">
                                            <img src="{{ $resolveImage($banner->hinh_anh, 'public/img/banner/banner-1.jpg') }}" alt="{{ $banner->tieu_de ?? $pageTitle }}">
                                        </div>
                                        @if($loop->first)
                                            <div class="banner__item__text">
                                                <h2>{{ $banner->tieu_de ?: mb_strtoupper($pageTitle ?? 'Sản phẩm') }}</h2>
                                                @if(!empty($banner->mo_ta))
                                                    <h4>{{ $banner->mo_ta }}</h4>
                                                @endif
                                                <a href="{{ $bannerUrl }}" class="primary-btn">Mua ngay <span class="arrow_right"></span></a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            @if($quickCategoryCards->isNotEmpty())
                <section class="product-spad shop-quick-cats">
                    <div class="container-fluid">
                        <div class="row">
                            @foreach($quickCategoryCards as $card)
                                <div class="col-lg-3 col-md-6 col-6">
                                    <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $card['slug']]) }}" class="shop-quick-card">
                                        <div class="shop-quick-card__image">
                                            <img src="{{ asset($card['image']) }}" alt="{{ $card['label'] }}">
                                        </div>
                                        <h6 class="shop-quick-card__label">{{ $card['label'] }}</h6>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

        @else
            <div class="shop-toolbar">
                <div class="shop-toolbar__left">
                    <div class="shop__sidebar__search shop-toolbar__search">
                        <form action="{{ url()->current() }}" method="GET">
                            <input type="text" name="keyword" value="{{ request('keyword', '') }}" placeholder="Tìm kiếm...">
                            <button type="submit"><span class="icon_search"></span></button>
                            @if(request()->has('sort'))
                            <input type="hidden" name="sort" value="{{ request()->sort }}">
                            @endif
                        </form>
                    </div>

                    <div class="shop-category-strip">
                        @foreach(($categoryNavItems ?? collect()) as $item)
                            @php
                                $currentParentId = optional($danhmucCurrent)->parent_id;
                                $isActiveCategory = optional($danhmucCurrent)->slug === $item->slug
                                    || ($currentParentId && (int) $currentParentId === (int) $item->id);
                            @endphp
                            <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $item->slug]) }}" class="shop-category-pill {{ $isActiveCategory ? 'is-active' : '' }}">
                                {{ $item->ten_danhmuc }}
                                <span>{{ $item->san_pham_count ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="shop-toolbar__right">
                    <p class="shop-toolbar__count">Hiển thị {{ $showFrom }}-{{ $showTo }} của {{ $sanpham->total() }} kết quả</p>
                    <div class="shop__product__option">
                        <div class="shop__product__option__right">
                            <p>Sắp xếp theo:</p>
                            <select onchange="location = this.value;">
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'date_desc']) }}" {{ request()->sort == 'date_desc' ? 'selected' : '' }}>Mới nhất</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'date_asc']) }}" {{ request()->sort == 'date_asc' ? 'selected' : '' }}>Cũ nhất</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request()->sort == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request()->sort == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'name_asc']) }}" {{ request()->sort == 'name_asc' ? 'selected' : '' }}>Tên A-Z</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'name_desc']) }}" {{ request()->sort == 'name_desc' ? 'selected' : '' }}>Tên Z-A</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row shop-product-grid">
                @forelse($sanpham as $sp)
                    @php
                        $imageSrc = $resolveImage($sp->hinh_anh, 'public/img/product/product-2.jpg');
                        $productDetailUrl = route('frontend.sanpham.chitiet', ['tenloai_slug' => $sp->DanhMuc->slug, 'tensanpham_slug' => $sp->slug]);
                    @endphp
                    <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                        <div class="product__item">
                            <a href="{{ $productDetailUrl }}" style="display:block;">
                                <div class="product__item__pic set-bg" data-setbg="{{ $imageSrc }}" style="background-image: url('{{ $imageSrc }}');"></div>
                            </a>
                            <div class="product__item__text">
                                <h5>{{ number_format($sp->don_gia) }}đ</h5>
                                <h6><a href="{{ $productDetailUrl }}" style="color: inherit;">{{ $sp->ten_san_pham }}</a></h6>
                                <span>{{ $sp->DanhMuc->ten_danhmuc ?? 'N/A' }}</span>
                                @if($sp->BienTheSanPham->pluck('mausac_id')->unique()->count() >= 2)
                                    <span>{{ $sp->BienTheSanPham->pluck('mausac_id')->unique()->count() }} màu</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="shop-empty-state">
                            <h3>Chưa có sản phẩm phù hợp</h3>
                            <p>Thử đổi danh mục hoặc từ khóa tìm kiếm để xem thêm sản phẩm.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="product__pagination">
                        {{ $sanpham->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

@endsection

@section('javascript')
@endsection
