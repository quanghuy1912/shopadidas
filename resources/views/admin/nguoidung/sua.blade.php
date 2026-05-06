@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white">Sửa Tài khoản: {{ $user->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.user.sua', ['id' => $user->id]) }}" method="post">
            @csrf
            <div class="mb-3"><label class="form-label">Họ tên</label><input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required />@error('name')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required />@error('email')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div>
            <div class="mb-3"><label class="form-label">Quyền hạn</label><select class="form-select @error('role') is-invalid @enderror" name="role" required><option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Người dùng (User)</option><option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option></select>@error('role')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div>
            <div class="mb-3 form-check"><input class="form-check-input" type="checkbox" id="change-password-checkbox" name="change_password_checkbox" /><label class="form-check-label" for="change-password-checkbox"> Đổi mật khẩu</label></div>
            <div id="change-password-group"><hr class/><div class="mb-3"><label class="form-label">Mật khẩu mới</label><input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" />@error('password')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div><div class="mb-3"><label class="form-label">Xác nhận mật khẩu mới</label><input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" />@error('password_confirmation')<div class="invalid-feedback"><strong>{{ $message }}</strong></div>@enderror</div></div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Cập nhật</button>
        </form>
    </div>
</div>
@endsection

@section('javascript')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        $("#change-password-group").hide();
        $("#change-password-checkbox").change(function() {
            if ($(this).is(":checked")) {
                $("#change-password-group").show();
                $("#change-password-group input").attr("required", "required");
            } else {
                $("#change-password-group").hide();
                $("#change-password-group input").removeAttr("required");
                $("#password").val('');
                $("#password_confirmation").val('');
            }
        });
        @if ($errors->any() && old('change_password_checkbox') == 'on')
            $("#change-password-checkbox").prop("checked", true);
            $("#change-password-group").show();
        @endif
    });
</script>
@endsection