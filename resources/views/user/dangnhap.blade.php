@extends('layouts.frontend')

@section('title', 'Đăng nhập')

@section('content')
    <section class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__text">
                        <h4>Đăng nhập</h4>
                        <div class="breadcrumb__links">
                            <a href="{{ route('frontend.home') }}">Trang chủ</a>
                            <span>Đăng nhập</span>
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
                        <h6 class="checkout__title text-center">Đăng nhập hệ thống</h6>
                        <div class="text-center mb-4">
                            <div class="mt-3 position-relative">
                                <hr>
                                <span class="position-absolute bg-white px-2 text-muted" style="top: -12px; left: 50%; transform: translateX(-50%);">HOẶC</span>
                            </div>
                        </div>
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            @if(session('warning'))
                                <div class="alert alert-warning text-center" role="alert">{{ session('warning') }}</div>
                            @endif
                            @if($errors->any())
                                <div class="alert alert-danger text-center" role="alert">Đăng nhập thất bại. Vui lòng kiểm tra lại thông tin.</div>
                            @endif
                            <div class="checkout__input">
                                <p>Tài khoản<span>*</span></p>
                                <input type="text" name="email" value="{{ old('email') }}" required autofocus placeholder="Email hoặc tên đăng nhập">
                                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                @error('username')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="checkout__input">
                                <p>Mật khẩu<span>*</span></p>
                                <input type="password" name="password" required placeholder="Nhập mật khẩu">
                                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="row mb-4">
                                <div class="col-6">
                                    <div class="checkout__input__checkbox">
                                        <label for="remember">Ghi nhớ đăng nhập<input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}><span class="checkmark"></span></label>
                                    </div>
                                </div>
                                <div class="col-6 text-right">
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-dark" style="font-size: 14px;">Quên mật khẩu?</a>
                                    @endif
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="site-btn w-100">ĐĂNG NHẬP</button>
                                <div class="mt-3"><span>Chưa có tài khoản?</span> <a href="{{ route('register') }}" class="text-primary font-weight-bold">Đăng ký ngay</a></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection