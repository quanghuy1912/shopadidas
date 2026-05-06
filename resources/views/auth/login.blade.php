@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<style>
    .login-page {
        padding: 60px 0;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .login-wrapper {
        width: 100%;
        max-width: 380px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(6px);
        padding: 30px;
        border-radius: 14px;
        color: #fff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
        position: relative;
        z-index: 5;
    }

    .login-title {
        text-align: center;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        margin-bottom: 6px;
        color: #f2f2f2;
    }

    .form-control.custom {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: none;
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
        outline: none;
    }

    .form-control.custom:focus {
        background: rgba(255, 255, 255, 0.11);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    }

    .btn-login {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        background: #ff6b6b;
        border: none;
        color: #fff;
        font-weight: 700;
    }

    .btn-login:hover {
        transform: translateY(-2px);
    }

    .google-btn {
        width: 100%;
        margin-top: 10px;
        padding: 10px;
        border-radius: 8px;
        background: #db4437;
        color: #fff;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }

    .invalid-feedback {
        display: block;
        color: #ffdede;
        font-size: 13px;
        margin-top: 6px;
    }

    @media (max-width:768px) {
        .login-page {
            padding: 30px 12px;
        }

        .login-wrapper {
            max-width: 420px;
        }
    }
</style>

<div class="login-page">
    <div class="login-wrapper">
        <div class="login-title">Đăng nhập</div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="text" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control custom">
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="form-control custom">
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember" style="color:#ddd;">Nhớ đăng nhập</label>
                    </div>
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="color:#f1f1f1; font-size:13px;">Quên mật khẩu?</a>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-login">Đăng nhập</button>
            </div>

            <a href="{{ url('auth/google') }}" class="google-btn">
                <i class="fa-brands fa-google"></i> Tiếp tục với Google
            </a>
        </form>
    </div>
</div>

@endsection