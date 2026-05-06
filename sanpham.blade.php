@extends('layouts.frontend')

@section('title', 'Cửa hàng')

@section('content')
<style>
    /* ===== Thanh tìm kiếm bo góc ===== */
    .shop__sidebar__search input[type="text"] {
        border-radius: 25px;
        padding: 10px 20px;
        border: 1px solid #ccc;
        transition: all 0.3s ease;
        width: 80%;
        color: #000;
    }

    .shop__sidebar__search input[type="text"]::placeholder {
        color: #888;
    }

    .shop__sidebar__search input[type="text"]:focus {
        outline: none;
        border-color: #ff0000;
        color: #000;
        box-shadow: 0 0 5px rgba(255,0,0,0.5);
    }

    .shop__sidebar__search button {
        border-radius: 50%;
        background: #ff0000;
        border: none;
        padding: 8px 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .shop__sidebar__search button:hover {
        background: #cc0000;
    }

    /* ===== Danh mục màu đen, hover đỏ ===== */
    .shop__sidebar__categories__items ul li a {
        color: #000;
        transition: color 0.3s ease;
        display: block;
    }

    .shop__sidebar__categories__items ul li a:hover {
        color: #ff0000;
    }
</style>
<section class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text">
                    <h4>Cửa hàng</h4>
                    <div class="breadcrumb__links">
                        <a href="{{ route('frontend.home') }}">Trang chủ</a>
                        <span>Cửa hàng</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="product-spad">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-6">
                <div class="product-item">
                    <img src="{{ asset('public/img/product/sneaker.png') }}" alt="">
                    <h6><a href="{{ route('frontend.sanpham.phanloai', 'giay') }}">SNEAKERS</a></h6>
                </div>
            </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="banner">
    <div class="container-fluid">
        <div class="row m-0">
            <!-- Banner 1 -->
            <div class="col-lg-4 col-md-4 col-12 p-0">
                <div class="banner__item">
                    <div class="banner__item__pic">
                        <img src="{{ asset('public/img/banner/banner-1.jpg') }}" alt="">
                    </div>
                    <div class="banner__item__text">   
                        <h2>SUPERSTAR</h2>                    
                        <h4>Biểu tượng nguyên bản.</h4>                    
                        <a href="{{ route('frontend.sanpham') }}" class="primary-btn">Mua ngay <span class="arrow_right"></span></a>                      </div>
                </div>
            </div>
            <!-- Banner 2 -->
            <div class="col-lg-4 col-md-4 col-12 p-0">
                <div class="banner__item">
                    <div class="banner__item__pic">
                        <img src="{{ asset('public/img/banner/banner-2.jpg') }}" alt="">
                    </div>
                    
                </div>
            </div>
            <!-- Banner 3 -->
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
<!-- Breadcrumb -->


<!-- Shop Section -->
<section class="shop spad">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="shop__sidebar">
                    <!-- Search -->
                    <div class="shop__sidebar__search">
                        <form action="{{ url()->current() }}" method="GET">
                            {{-- Luôn trống sau submit --}}
                            <input type="text" name="keyword" value="" placeholder="Tìm kiếm...">
                            <button type="submit"><span class="icon_search"></span></button>
                            @if(request()->has('sort'))
                                <input type="hidden" name="sort" value="{{ request()->sort }}">
                            @endif
                        </form>
                    </div>

                    <!-- Categories -->
                    <div class="shop__sidebar__accordion">
                        <div class="accordion" id="accordionExample">
                            <div class="card">
                                <div class="card-heading">
                                    <a data-toggle="collapse" data-target="#collapseOne">DANH MỤC</a>
                                </div>
                                <div id="collapseOne" class="collapse show" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <div class="shop__sidebar__categories__items">
                                            <ul>
                                                @foreach($danhmuc as $item)
                                                    <li>
                                                        <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $item->slug]) }}">
                                                            {{ $item->ten_danhmuc }} 
                                                            <span>({{ $item->san_pham_count }})</span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product List -->
            <div class="col-lg-9">
                <!-- Options -->
                <div class="shop__product__option">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="shop__product__option__left">
                                <p>Hiển thị {{ $sanpham->firstItem() }}-{{ $sanpham->lastItem() }} của {{ $sanpham->total() }} kết quả</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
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

                <!-- Products -->
                <div class="row">
                    @foreach($sanpham as $sp)
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="product__item">
                            <div class="product__item__pic set-bg" 
                                 data-setbg="{{ !empty($sp->hinh_anh) ? asset('public/storage/' . $sp->hinh_anh) : asset('public/img/product/product-2.jpg') }}">
                                <ul class="product__hover">
                                    <li><a href="{{ route('frontend.sanpham.chitiet', ['tenloai_slug' => $sp->DanhMuc->slug, 'tensanpham_slug' => $sp->slug]) }}"><img src="{{ asset('public/img/icon/search.png') }}" alt=""></a></li>
                                </ul>
                            </div>
                            <div class="product__item__text">
                                <h6>{{ $sp->ten_san_pham }}</h6>
                                <a href="{{ route('frontend.sanpham.chitiet', ['tenloai_slug' => $sp->DanhMuc->slug, 'tensanpham_slug' => $sp->slug]) }}" class="add-cart">+ Xem chi tiết</a>
                                <div class="rating">
                                    <i class="fa fa-star-o"></i>
                                    <i class="fa fa-star-o"></i>
                                    <i class="fa fa-star-o"></i>
                                    <i class="fa fa-star-o"></i>
                                    <i class="fa fa-star-o"></i>
                                </div>
                                <h5>{{ number_format($sp->don_gia) }}đ</h5>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="product__pagination">
                            {{ $sanpham->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
