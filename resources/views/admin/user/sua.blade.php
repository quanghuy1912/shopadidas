@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Cập nhật Tài khoản</h5>
        <a href="{{ route('admin.user') }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.user.sua', ['id' => $user->id]) }}" method="post">
            @csrf
            <div class="mb-3"><label class="form-label" for="name">Họ và tên <span class="text-danger">*</span></label><input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required />@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="email">Địa chỉ Email <span class="text-danger">*</span></label><input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required />@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="role">Quyền hạn <span class="text-danger">*</span></label><select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required><option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Quản trị viên</option><option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Khách hàng</option></select>@error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <hr />
            <div class="mb-3 form-check"><input class="form-check-input" type="checkbox" id="change_password_checkbox" name="change_password_checkbox" /><label class="form-check-label" for="change_password_checkbox">Đổi mật khẩu</label></div>
            <div id="change_password_group" style="display: none;"><div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="password">Mật khẩu mới</label><input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" />@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-6 mb-3"><label class="form-label" for="password_confirmation">Xác nhận mật khẩu mới</label><input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" />@error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div></div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Cập nhật</button>
        </form>
    </div>
</div>
@endsection

@section('javascript')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        $("#change_password_checkbox").change(function() {
            if ($(this).is(":checked")) {
                $("#change_password_group").show();
                $("#change_password_group input").attr("required", "required");
            } else {
                $("#change_password_group").hide();
                $("#change_password_group input").removeAttr("required");
                $("#change_password_group input").val("");
            }
        });
    });
</script>
@endsection