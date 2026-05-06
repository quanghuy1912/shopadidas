@extends('layouts.frontend')

@section('title', 'Trang chủ')

@section('content')
<div class="header__promo-strip">
    <div class="container-custom header__promo-strip__inner">
        <span>Hyperboost Edge is here. Shop Now.</span>
        <a href="{{ route('frontend.sanpham') }}" aria-label="Xem thêm">→</a>
    </div>
</div>

<section class="hero">
    <div class="hero__slider owl-carousel">
        <div class="hero__items">
            <video autoplay muted loop playsinline class="hero-video">
                <source src="{{ asset('public/img/hero/hero_1.mp4') }}" type="video/mp4">
            </video>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-5 col-lg-7 col-md-8 text-center">
                        <div class="hero__text">
                            <h6>Adidas Originals</h6>
                            <a href="{{ route('frontend.sanpham') }}" class="primary-btn">Mua ngay <span class="arrow_right"></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero__items">
            <video autoplay muted loop playsinline class="hero-video">
                <source src="{{ asset('public/img/hero/hero_2.mp4') }}" type="video/mp4">
            </video>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-5 col-lg-7 col-md-8 text-center">
                        <div class="hero__text">
                            <h6>Adidas Originals</h6>
                            <a href="{{ route('frontend.sanpham') }}" class="primary-btn">Mua ngay <span class="arrow_right"></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product-slider product-section">
    <div class="container-fluid">
        <div class="product-title">
            <button class="tag active" data-filter="zne">Suppernova</button>
            <button class="tag" data-filter="fast">Bán chạy nhất</button>
            <button class="tag" data-filter="sport">Hàng mới về</button>
            <a href="#" class="view-all">VIEW ALL</a>
        </div>

        <div class="product-carousel owl-carousel">
            <div class="product-item" data-category="zne">
                <img src="{{ asset('public/img/product/Tui_1.avif') }}">
                <div class="product-info">
                    <h6>800.000đ</h6>
                    <h5>TÚI ĐEO VAI MUST HAVES</h5>
                    <span>Sportswear</span>
                </div>
            </div>

            <div class="product-item" data-category="zne">
                <img src="{{ asset('public/img/product/Tui_2.avif') }}">
                <div class="product-info">
                    <h6>2.000.000đ</h6>
                    <h5>TÚI DUFFEL FAVORITE</h5>
                    <span>Sportswear</span>
                </div>
            </div>

            <div class="product-item" data-category="fast">
                <img src="{{ asset('public/img/product/Giay_1.avif') }}">
                <div class="product-info">
                    <h6>2.800.000đ</h6>
                    <h5>GIÀY CLIMACOOL SPW</h5>
                    <span>Sportswear</span>
                </div>
            </div>

            <div class="product-item" data-category="fast">
                <img src="{{ asset('public/img/product/Giay_1.avif') }}">
                <div class="product-info">
                    <h6>2.800.000đ</h6>
                    <h5>GIÀY RUNNING PRO</h5>
                    <span>Sportswear</span>
                </div>
            </div>

            <div class="product-item" data-category="sport">
                <img src="{{ asset('public/img/product/Giay_1.avif') }}">
                <div class="product-info">
                    <h6>2.800.000đ</h6>
                    <h5>GIÀY TRAINING X</h5>
                    <span>Sportswear</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="banner">
    <div class="container-fluid">
        <div class="row m-0">
            <div class="col-lg-4 col-md-4 col-12 p-0">
                <div class="banner__item">
                    <div class="banner__item__pic">
                        <img src="{{ asset('public/img/banner/banner-1.jpg') }}" alt="">
                    </div>
                    <div class="banner__item__text">
                        <h2>SUPERSTAR</h2>
                        <h4>Biểu tượng nguyên bản.</h4>
                        <a href="{{ route('frontend.sanpham') }}" class="primary-btn">Mua ngay <span class="arrow_right"></span></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-12 p-0">
                <div class="banner__item">
                    <div class="banner__item__pic">
                        <img src="{{ asset('public/img/banner/banner-2.jpg') }}" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-12 p-0">
                <div class="banner__item">
                    <div class="banner__item__pic">
                        <img src="{{ asset('public/img/banner/banner-4.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product-spad">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <ul class="filter__controls">
                    <li class="active" data-filter="*">Hàng Mới Về</li>
                    <li data-filter=".new-arrivals">Bán Chạy</li>
                    <li data-filter=".hot-sales">Giảm Giá Sốc</li>
                </ul>
            </div>
        </div>

        <div class="row product__filter">
            @if(isset($sanpham_moi) && count($sanpham_moi) > 0)
            @foreach($sanpham_moi as $sp)
            <div class="col-lg-3 col-md-3 col-sm-6 mix new-arrivals">
                <div class="product__item">
                    @php
                        $rawPath = trim((string) ($sp->hinh_anh ?? ''));
                        $imageSrc = asset('public/img/product/product-1.jpg');

                        if ($rawPath !== '') {
                            $normalized = ltrim($rawPath, '/\\');
                            if (str_starts_with($normalized, 'public/')) {
                                $normalized = preg_replace('#^public/#', '', $normalized);
                            }

                            if (str_starts_with($normalized, 'uploads/')) {
                                $storagePath = substr($normalized, strlen('uploads/'));
                                $localFile = storage_path('app/public/' . $storagePath);
                                if (file_exists($localFile)) {
                                    $imageSrc = asset('public/storage/' . $storagePath);
                                }
                            } else {
                                $localFile = public_path($normalized);
                                if (file_exists($localFile)) {
                                    $imageSrc = asset('public/' . $normalized);
                                }
                            }
                        }
                    @endphp
                    @php
                        $productDetailUrl = route('frontend.sanpham.chitiet', ['tenloai_slug' => $sp->DanhMuc->slug, 'tensanpham_slug' => $sp->slug]);
                    @endphp
                    <a href="{{ $productDetailUrl }}" style="display:block;">
                        <div class="product__item__pic">
                            <img src="{{ $imageSrc }}" 
                                style="width:100%; height:500px; object-fit:cover;">
                            <span class="label">Mới</span>
                        </div>
                    </a>
                    <div class="product__item__text">
                        <h5>{{ number_format($sp->don_gia) }}đ</h5>
                        <br>
                        <h6><a href="{{ $productDetailUrl }}" style="color: inherit;">{{ $sp->ten_san_pham }}</a></h6>
                        <span>{{ $sp->DanhMuc->ten_danhmuc ?? 'N/A' }}</span><br>

                        @if($sp->BienTheSanPham->pluck('mausac_id')->unique()->count() >= 2)
                        <span>{{ $sp->BienTheSanPham->pluck('mausac_id')->unique()->count() }} màu</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
            @else
            <div class="col-12 text-center">
                <p>Chưa có sản phẩm nào.</p> 
            </div>
            @endif
        </div>
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="hero__social">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-pinterest"></i></a>
                    <a href="#"><i class="fa fa-instagram"></i></a>
                </div>
            </div>
        </div>
</section>

<section class="product-interest">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class='section-title'>
                    <h2>SẢN PHẨM BẠN QUAN TÂM</h2>
                </div>
            </div>
        </div>

        <div class="product-interest-carousel owl-carousel">
            <div class="product-item">
                <img src="{{ asset('public/img/product/product-1.jpg') }}">
                <div class="product-info">
                    <h6 style="color:red;">1.530.000đ</h6>
                    <span class="old-price">1.800.000đ -15%</span>
                    <h5>Giày Duramo SL</h5>
                </div>
            </div>

            <div class="product-item">
                <img src="{{ asset('public/img/product/product-2.jpg') }}">
                <div class="product-info">
                    <h6 style="color:red;">840.000đ</h6>
                    <span class="old-price">1.050.000đ -20%</span>
                    <h5>Áo Thun Runners</h5>
                </div>
            </div>

            <div class="product-item">
                <img src="{{ asset('public/img/product/product-3.jpg') }}">
                <div class="product-info">
                    <h6>1.400.000đ</h6>
                    <h5>Giày Run 60s 2.0</h5>
                </div>
            </div>

            <div class="product-banner special-banner">
                <img src="{{ asset('public/img/banner/banner-3.jpg') }}">
                <span class="tag">Được đề xuất cho bạn</span>
                <span class="category">Soccer</span>
            </div>

            <div class="product-item">
                <img src="{{ asset('public/img/product/product-5.jpg') }}">
                <div class="product-info">
                    <h6>750.000đ</h6>
                    <h5>Dép Adilette</h5>
                </div>
            </div>

            <div class="product-item">
                <img src="{{ asset('public/img/product/product-6.jpg') }}">
                <div class="product-info">
                    <h6>990.000đ</h6>
                    <h5>Áo Training</h5>
                </div>
            </div>

            <div class="product-item">
                <img src="{{ asset('public/img/product/product-8.jpg') }}">
                <div class="product-info">
                    <h6>990.000đ</h6>
                    <h5>Áo Training</h5>
                </div>
            </div>
            <div class="product-banner special-banner">
                <img src="{{ asset('public/img/banner/banner-4.jpg') }}">
                <span class="tag">Được đề xuất cho bạn</span>
                <span class="category">Running</span>
            </div>

            <div class="product-item">
                <img src="{{ asset('public/img/product/product-7.jpg') }}">
                <div class="product-info">
                    <h6>990.000đ</h6>
                    <h5>Áo Training</h5>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="banner">
    <div class="container-fluid p-0">
        <div class="row m-0">
            <div class="col-12 p-0">
                <div class="banner__item">
                    <div class="banner__item__pic">
                        <img src="{{ asset('public/img/banner/banner-5.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script>
    $(document).ready(function() {
        $('.hero__slider').owlCarousel({
            items: 1,
            loop: true,
            autoplay: true,
            autoplayTimeout: 5000,
            smartSpeed: 1200,
            nav: false,
            dots: true
        });

        var owl = $('.product-carousel');
        owl.owlCarousel({
            loop: false,
            margin: 20,
            nav: true,
            dots: true,
            navText: ["&#8592;", "&#8594;"],
            responsive: {
                0: { items: 1 },
                768: { items: 2 },
                992: { items: 3 },
                1200: { items: 4 }
            }
        });
        $('.product-interest-carousel').owlCarousel({
            loop: false,
            margin: 20,
            nav: true,
            dots: false,
            navText: ["&#8592;", "&#8594;"],
            slideBy: 1,
            responsive: {
                0: { items: 2 },
                768: { items: 3 },
                992: { items: 4 },
                1200: { items: 6 }
            }
        });

        $('.product-section').each(function() {
            var section = $(this);
            var owl = section.find('.product-carousel');

            section.find('.tag').click(function() {
                var filter = $(this).data('filter');

                section.find('.tag').removeClass('active');
                $(this).addClass('active');

                section.find('.product-item').each(function() {
                    if ($(this).data('category') == filter) {
                        $(this).removeClass('hide-item');
                    } else {
                        $(this).addClass('hide-item');
                    }
                });

                owl.trigger('destroy.owl.carousel');

                owl.owlCarousel({
                    loop: false,
                    margin: 20,
                    nav: true,
                    dots: true,
                    navText: ["&#8592;", "&#8594;"],
                    responsive: {
                        0: { items: 1 },
                        768: { items: 2 },
                        992: { items: 3 },
                        1200: { items: 4 }
                    }
                });
            });
        });
    });
</script>
@endsection
