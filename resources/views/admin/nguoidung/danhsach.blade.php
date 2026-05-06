@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center p-3">
        <h5 class="mb-0 text-primary">
            <i class="fa-solid fa-users fa-fw me-2"></i> Danh sách tài khoản
        </h5>
        <a href="{{ route('admin.user.them') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="fa-solid fa-user-plus fa-fw me-1"></i> Thêm mới
        </a>
    </div>
    
    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-sm mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th width="25%">Họ tên</th>
                        <th width="25%">Email</th>
                        <th width="15%">Username</th>
                        <th width="10%" class="text-center">Quyền hạn</th>
                        <th width="10%" class="text-center" colspan="2">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->username ?? 'N/A' }}</td>
                        <td class="text-center">
                            @if($u->role == 'admin') 
                                <span class="badge bg-danger fw-bold shadow-sm">ADMIN</span>
                            @else 
                                <span class="badge bg-secondary">User</span> 
                            @endif
                        </td>
                        
                        <!-- N�t S?a -->
                        <td class="text-center">
                            <a href="{{ route('admin.user.sua', ['id' => $u->id]) }}" 
                               class="btn btn-sm btn-outline-warning" 
                               title="S?a">
                                <i class="fa-solid fa-edit fa-fw"></i>
                            </a>
                        </td>
                        
                        <!-- N�t X�a -->
                        <td class="text-center">
                            <a href="{{ route('admin.user.xoa', ['id' => $u->id]) }}" 
                               class="btn btn-sm btn-outline-danger" 
                               title="X�a"
                               onclick="return confirm('B?n c� ch?c ch?n mu?n x�a t�i kho?n {{ $u->name }} kh�ng?')">
                                <i class="fa-solid fa-trash-alt fa-fw"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Phân trang -->
        <div class="d-flex justify-content-end mt-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
        
    </div>
</div>
@endsection