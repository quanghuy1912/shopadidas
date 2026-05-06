@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0 text-primary"><i class="fa-solid fa-gauge me-2"></i> Trang chủ Quản trị</h5>
    </div>
    <div class="card-body">
        @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
        @endif

        <div class="alert alert-info">
            Chào mừng bạn đến với trang quản trị hệ thống <strong>Shop Quần Áo</strong>!
        </div>

        <p>Tại đây bạn có thể quản lý:</p>
        <div class="row g-3">
            <div class="col-md-3"><a href="{{ route('admin.sanpham') }}" class="card text-decoration-none text-dark h-100 shadow-sm hover-shadow">
                    <div class="card-body text-center"><i class="fa-solid fa-shirt fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Sản phẩm</h5>
                    </div>
                </a></div>
            <div class="col-md-3"><a href="{{ route('admin.donhang') }}" class="card text-decoration-none text-dark h-100 shadow-sm hover-shadow">
                    <div class="card-body text-center"><i class="fa-solid fa-file-invoice-dollar fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Đơn hàng</h5>
                    </div>
                </a></div>
            <div class="col-md-3"><a href="{{ route('admin.user') }}" class="card text-decoration-none text-dark h-100 shadow-sm hover-shadow">
                    <div class="card-body text-center"><i class="fa-solid fa-users fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Tài khoản</h5>
                    </div>
                </a></div>
            <div class="col-md-3"><a href="{{ route('admin.bienthesanpham') }}" class="card text-decoration-none text-dark h-100 shadow-sm hover-shadow">
                    <div class="card-body text-center"><i class="fa-solid fa-boxes-stacked fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Kho hàng</h5>
                    </div>
                </a></div>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
    }
</style>
@endsection