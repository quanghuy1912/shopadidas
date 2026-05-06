@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<style>
.register-page {
    padding: 60px 0;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    background: linear-gradient(135deg, #667eea, #764ba2);
}
.register-wrapper {
    width: 100%;
    max-width: 400px;
    margin: 0 auto;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(6px);
    padding: 30px;
    border-radius: 14px;
    color: #fff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    position: relative;
    z-index: 5;
}
.register-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}
.register-header h2 {
    font-weight: 700;
    font-size: 20px;
    color: #fff;
}
.register-header span {
    font-size: 16px;
    font-weight: 500;
    color: #fff;
}
.form-group { margin-bottom: 16px; }
.form-group label { display:block; font-size:14px; margin-bottom:6px; color: #f2f2f2; }
.form-control.custom {
    width:100%;
    padding:10px 12px;
    border-radius:8px;
    border: none;
    background: rgba(255,255,255,0.12);
    color: #fff;
    outline: none;
}
.form-control.custom:focus {
    background: rgba(255,255,255,0.18);
    box-shadow: 0 4px 14px rgba(0,0,0,0.25);
}
.btn-register {
    width:100%;
    padding:10px;
    border-radius:8px;
    background: #ff6b6b;
    border: none;
    color: #fff;
    font-weight: 700;
}
.btn-register:hover { transform: translateY(-2px); }
.google-btn {
    width:100%;
    margin-top:10px;
    padding:10px;
    border-radius:8px;
    background:#db4437;
    color:#fff;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    text-decoration:none;
}
.invalid-feedback { display:block; color:#ffdede; font-size:13px; margin-top:6px; }
@media (max-width:768px) {
    .register-page { padding: 30px 12px; }
    .register-wrapper { max-width: 420px; }
}
</style>

<div class="register-page">
    <div class="register-wrapper">
        <div class="register-header">
            <h2>Quản trị hệ thống</h2>
            <span>Đăng ký</span>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Họ và tên</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="form-control custom">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control custom">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control custom">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password-confirm">Xác nhận mật khẩu</label>
                <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control custom">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-register">Đăng ký</button>
            </div>

            <a href="{{ url('auth/google') }}" class="google-btn">
                <i class="fa-brands fa-google"></i> Tiếp tục với Google
            </a>

            <p class="text-center mt-3">
                Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
            </p>
        </form>
    </div>
</div>

@endsection