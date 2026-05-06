@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Thêm Tài khoản mới</h5>
        <a href="{{ route('admin.user') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.user.them') }}" method="post">
            @csrf
            <div class="mb-3"><label class="form-label" for="name">Họ và tên <span class="text-danger">*</span></label><input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required />@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="email">Địa chỉ Email <span class="text-danger">*</span></label><input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required />@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="password">Mật khẩu <span class="text-danger">*</span></label><input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required />@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-6 mb-3"><label class="form-label" for="password_confirmation">Xác nhận mật khẩu <span class="text-danger">*</span></label><input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required />@error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div>
            <div class="mb-3"><label class="form-label" for="role">Quyền hạn <span class="text-danger">*</span></label><select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required><option value="">-- Chọn quyền --</option><option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option><option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Khách hàng (User)</option></select>@error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu vào CSDL</button>
        </form>
    </div>
</div>
@endsection