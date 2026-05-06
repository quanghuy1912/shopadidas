@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white">Thêm Tài khoản mới</div>
    <div class="card-body">
        <form action="{{ route('admin.user.them') }}" method="post">
            @csrf
            <div class="mb-3"><label class="form-label">Họ tên</label><input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required />@error('name')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required />@error('email')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div>
            <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Mật khẩu</label><input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required />@error('password')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div><div class="col-md-6 mb-3"><label class="form-label">Xác nhận mật khẩu</label><input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" required />@error('password_confirmation')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div></div>
            <div class="mb-3"><label class="form-label">Quyền hạn</label><select class="form-select @error('role') is-invalid @enderror" name="role" required><option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Người dùng (User)</option><option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option></select>@error('role')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div>
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-user-plus me-1"></i> Thêm tài khoản</button>
        </form>
    </div>
</div>
@endsection