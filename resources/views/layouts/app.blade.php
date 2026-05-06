<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - {{ config('app.name', 'Laravel') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f0f2f5; }
        .navbar { background-color: #343a40 !important; } /* Màu tối cho Admin */
        .navbar-brand, .nav-link { color: #e9ecef !important; }
        .nav-link:hover { color: #fff !important; }
        .dropdown-menu { border-radius: 0.5rem; }
    </style>
    @yield('css')
</head>

<body>
    <div id="app" class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('admin.home') }}">
                    <i class="fa-solid fa-user-shield me-2"></i> QUẢN TRỊ HỆ THỐNG
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.danhmuc') }}"><i class="fa-solid fa-list me-1"></i> Danh mục</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.hangsanxuat') }}"><i class="fa-solid fa-industry me-1"></i> Hãng SX</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.sanpham') }}"><i class="fa-solid fa-shirt me-1"></i> Sản phẩm</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fa-solid fa-sliders me-1"></i> Thuộc tính
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.kichco') }}">Kích cỡ</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.mausac') }}">Màu sắc</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.tinhtrang') }}">Tình trạng đơn</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.bienthesanpham') }}"><i class="fa-solid fa-boxes-stacked me-1"></i> Kho</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.donhang') }}"><i class="fa-solid fa-file-invoice-dollar me-1"></i> Đơn hàng</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-light fa-fw fa-newspaper"></i> Quản lý bài viết
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.chude') }}">
                                            <i class="fa-light fa-fw fa-list-tree"></i> Chủ đề
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.baiviet') }}">
                                            <i class="fa-light fa-fw fa-newspaper"></i> Bài viết
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.binhluanbaiviet') }}">
                                            <i class="fa-light fa-fw fa-comments"></i> Bình luận bài viết
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.user') }}"><i class="fa-solid fa-users me-1"></i> Tài khoản</a>
                            </li>
                        @endauth
                    </ul>

                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Đăng nhập</a></li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fa-solid fa-user-circle me-1"></i> {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end shadow">
                                    <a class="dropdown-item" href="{{ route('admin.magiamgia') }}">
                                        <i class="fa-solid fa-tags me-2 text-warning"></i> Mã giảm giá
                                    </a>
                                    <a class="dropdown-item" href="{{ route('frontend.home') }}" target="_blank">
                                        <i class="fa-solid fa-globe me-2 text-info"></i> Xem trang chủ
                                    </a>
                                    <a class="dropdown-item" href="{{ route('frontend.home') }}" target="_blank">
                                        <i class="fa-solid fa-globe me-2 text-info"></i> Thống kê doanh thu
                                    </a>
                                    <hr class="dropdown-divider">
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> Đăng xuất
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4 container flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fa-solid fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white text-center text-muted py-3 border-top shadow-sm mt-auto">
            <small>&copy; {{ date('Y') }} - Hệ thống quản lý Shop Quần Áo (Laravel Admin)</small>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('javascript')
</body>
</html>
