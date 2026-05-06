@extends('layouts.frontend')

@section('title', 'Đăng ký tài khoản')

@section('content')
    <section class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__text">
                        <h4>Đăng ký</h4>
                        <div class="breadcrumb__links">
                            <a href="{{ route('frontend.home') }}">Trang chủ</a>
                            <span>Đăng ký</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="checkout spad">
        <div class="container">
            <div class="checkout__form">
                <div class="row d-flex justify-content-center">
                    <div class="col-lg-6 col-md-8">
                        <h6 class="checkout__title text-center">Tạo tài khoản mới</h6>
                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="checkout__input"><p>Họ và tên<span>*</span></p><input type="text" name="name" value="{{ old('name') }}" required placeholder="Nhập họ tên đầy đủ">@error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                            <div class="checkout__input"><p>Email<span>*</span></p><input type="email" name="email" value="{{ old('email') }}" required placeholder="Nhập địa chỉ email">@error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                            <div class="checkout__input"><p>Mật khẩu<span>*</span></p><input type="password" name="password" required placeholder="Tạo mật khẩu">@error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
                            <div class="checkout__input"><p>Xác nhận mật khẩu<span>*</span></p><input type="password" name="password_confirmation" required placeholder="Nhập lại mật khẩu"></div>
                            <div class="text-center mt-4"><button type="submit" class="site-btn w-100">ĐĂNG KÝ</button><div class="mt-3"><span>Đã có tài khoản?</span> <a href="{{ route('login') }}" class="text-primary font-weight-bold">Đăng nhập ngay</a></div></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection