@extends('layouts.frontend')

@section('title', 'Ho so ca nhan')

@section('content')
<section class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text">
                    <h4>Hồ sơ của tôi</h4>
                    <div class="breadcrumb__links">
                        <a href="{{ route('frontend.home') }}">Trang chủ</a>
                        <span>Thông tin tài khoản</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="checkout spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-4">
                <div class="checkout__order profile-sidebar shadow-sm border-0">
                    <div class="text-center mb-4">
                        <div class="profile-userpic">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=000&color=fff&size=128" class="img-responsive rounded-circle" alt="">
                        </div>
                        <div class="profile-usertitle mt-3">
                            <div class="profile-usertitle-name fw-bold text-uppercase">{{ Auth::user()->name }}</div>
                            <div class="profile-usertitle-job text-muted small">Thành viên</div>
                        </div>
                    </div>

                    <div class="profile-usermenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a href="{{ route('user.hosocanhan') }}" class="nav-link active">
                                    <i class="fa fa-user-circle me-2"></i> Hồ sơ cá nhân
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('user.donhang') }}" class="nav-link">
                                    <i class="fa fa-shopping-bag me-2"></i> Đơn hàng của tôi
                                </a>
                            </li>
                            @if (Auth::user()->role === 'admin')
                                <li class="nav-item">
                                    <a href="{{ route('admin.home') }}" class="nav-link">
                                        <i class="fa fa-cogs me-2"></i> Quản trị hệ thống
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item mt-3 border-top pt-3">
                                <a href="{{ route('user.dangxuat') }}" onclick="event.preventDefault(); document.getElementById('account-logout-form').submit();" class="nav-link text-danger">
                                    <i class="fa fa-sign-out me-2"></i> Đăng xuất
                                </a>
                            </li>
                        </ul>

                        <form id="account-logout-form" action="{{ route('user.dangxuat') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-9 col-md-8">
                <div class="checkout__form bg-white p-4 shadow-sm rounded">
                    <h4 class="mb-4 border-bottom pb-3">Cập nhật thông tin</h4>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.hosocanhan') }}" method="POST" id="profile-form">
                        @csrf

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Họ và tên<span>*</span></p>
                                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Email (Khong the thay doi)<span>*</span></p>
                                    <input type="email" name="email" value="{{ Auth::user()->email }}" readonly style="background-color: #f5f5f5;">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <h6 class="text-muted mb-3">
                                    <i class="fa fa-lock me-1"></i> Thay đổi mật khẩu (Bỏ trống nếu không đổi)
                                </h6>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Mật khẩu mới</p>
                                    <input type="password" name="password" placeholder="Nhap mat khau moi..." autocomplete="new-password">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Xác nhận mật khẩu</p>
                                    <input type="password" name="password_confirmation" placeholder="Nhap lai mat khau moi..." autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <button type="submit" class="site-btn w-100 mt-3">LƯU THAY ĐỔI</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .profile-sidebar { padding: 30px 20px; background: #fff; }
    .profile-userpic img { float: none; margin: 0 auto; width: 100px; height: 100px; border-radius: 50%; }
    .profile-usermenu { margin-top: 30px; }
    .profile-usermenu ul li { border-bottom: 1px solid #f0f4f7; }
    .profile-usermenu ul li:last-child { border-bottom: none; }
    .profile-usermenu ul li a {
        color: #93a3b5;
        font-size: 14px;
        font-weight: 400;
        padding: 15px 0;
        display: block;
        text-decoration: none;
        transition: all 0.3s;
    }
    .profile-usermenu ul li a i { margin-right: 8px; font-size: 14px; }
    .profile-usermenu ul li a:hover { background-color: #fafcfd; color: #111; padding-left: 10px; }
    .profile-usermenu ul li a.active { color: #111; font-weight: bold; border-left: 2px solid #111; padding-left: 10px; }
    .checkout__input input { color: #111; }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileForm = document.getElementById('profile-form');

        if (!profileForm) {
            return;
        }

        profileForm.addEventListener('submit', function() {
            const passwordInput = profileForm.querySelector('input[name="password"]');
            const passwordConfirmationInput = profileForm.querySelector('input[name="password_confirmation"]');

            if (passwordInput) {
                passwordInput.value = passwordInput.value.trim();
            }

            if (passwordConfirmationInput) {
                passwordConfirmationInput.value = passwordConfirmationInput.value.trim();
            }
        });
    });
</script>
@endsection
