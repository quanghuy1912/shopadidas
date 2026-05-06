@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-users"></i> Danh sách Tài khoản</span>
        <a href="{{ route('admin.user.them') }}" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-user-plus"></i> Thêm mới
        </a>
    </div>
    <div class="card-body table-responsive">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <table class="table table-bordered table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="20%">Họ và tên</th>
                    <th width="15%">Tên đăng nhập</th>
                    <th width="30%">Email</th>
                    <th width="10%">Quyền hạn</th>
                    <th width="5%" class="text-center">Sửa</th>
                    <th width="5%" class="text-center">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $value)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $value->name }}</td>
                    <td>{{ $value->username }}</td>
                    <td>{{ $value->email }}</td>
                    <td>
                        @if($value->role == 'admin')
                            <span class="badge bg-danger">Quản trị viên</span>
                        @else
                            <span class="badge bg-secondary">Khách hàng</span>
                        @endif
                    </td>

                    <td class="text-center">
                        <a href="{{ route('admin.user.sua', ['id' => $value->id]) }}" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                    </td>

                    <td class="text-center">
                        <a href="{{ route('admin.user.xoa', ['id' => $value->id]) }}"
                           onclick="return confirm('Bạn có muốn xóa tài khoản {{ $value->name }} không?')"
                           class="btn btn-danger btn-sm">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
