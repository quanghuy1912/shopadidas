@extends('layouts.frontend')

@section('title', 'Đơn hàng của tôi')

@section('content')
<section class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text">
                    <h4>Đơn hàng của tôi</h4>
                    <div
                        class="breadcrumb__links">
                        <a href="{{ route('frontend.home') }}">Trang chủ</a>
                        <span>Lịch sử đơn hàng</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="checkout spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="checkout__order">
                    <h4 class="order__title">Tài khoản</h4>
                    <ul class="checkout__total__products">
                        <li>
                            <a href="{{ route('user.hosocanhan') }}" class="text-dark">Hồ sơ cá nhân

                            </a>
                        </li>
                        <li><a href="{{ route('user.donhang') }}" class="text-danger fw-bold">Đơn hàng của tôi</a></li>
                        <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-dark">Đăng xuất</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="checkout__form">
                    <h4 class="mb-4">Lịch sử mua hàng</h4>@if($donhang->count() > 0)<div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center">Mã đơn</th>
                                    <th>Ngày đặt</th>
                                    <th>Địa chỉ giao hàng</th>
                                    <th>Trạng thái</th>
                                    <th>Chi tiết</th>
                                </tr>
                            </thead>
                            <tbody>@foreach($donhang as $dh)<tr>
                                    <td class="text-center align-middle"><strong>#{{ $dh->id }}</strong></td>
                                    <td class="align-middle">{{ $dh->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="align-middle">
                                        <div class="mb-1"><i class="fa fa-map-marker text-danger mr-1"></i>{{ $dh->dia_chi_giao_hang ?? $dh->diachigiaohang ?? 'Chưa cập nhật' }}</div>
                                        <div><i class="fa fa-phone text-success mr-1"></i>{{ $dh->dien_thoai_giao_hang ?? $dh->dienthoaigiaohang ?? '---' }}</div>
                                    </td>
                                    @php
                                        $statusClass = 'bg-secondary text-white';
                                        $statusCode = $dh->TrangThaiDonHang->ma ?? '';
                                        if ($statusCode === 'pending') {
                                            $statusClass = 'bg-info text-dark';
                                        } elseif ($statusCode === 'confirmed') {
                                            $statusClass = 'bg-warning text-dark';
                                        } elseif ($statusCode === 'shipping') {
                                            $statusClass = 'bg-primary text-white';
                                        } elseif ($statusCode === 'completed') {
                                            $statusClass = 'bg-success text-white';
                                        } elseif ($statusCode === 'cancelled') {
                                            $statusClass = 'bg-danger text-white';
                                        }
                                    @endphp
                                    <td class="align-middle"><span class="badge {{ $statusClass }} p-2">{{ $dh->TrangThaiDonHang->ten_trang_thai ?? 'N/A' }}</span></td>
                                    <td class="align-middle text-center">
                                        <a href="{{ route('user.donhang.chitiet', ['id' => $dh->id]) }}" class="btn btn-primary btn-sm me-1">Xem</a>
                                        @if($dh->tinhtrangdonhang_id == 1)
                                            <button type="button" class="btn btn-danger btn-sm cancel-order-button" data-toggle="modal" data-target="#cancelOrderModal" data-order-url="{{ route('user.donhang.huy', ['id' => $dh->id]) }}" data-order-code="#{{ $dh->id }}">
                                                Hủy
                                            </button>
                                        @endif
                                    </td>
                                </tr>@endforeach</tbody>
                        </table>
                    </div>

                    <div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="cancelOrderModalLabel">Xác nhận hủy đơn</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                </div>
                                <div class="modal-body">
                                    Bạn có chắc chắn muốn hủy đơn <strong id="cancelOrderCode"></strong>? Thao tác này sẽ trả hàng về kho và không thể hoàn tác.
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                    <form id="cancelOrderForm" method="post" action="">
                                        @csrf
                                        <button type="submit" class="btn btn-danger">Xác nhận hủy</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    @else<div class="alert alert-warning text-center">Bạn chưa có đơn hàng nào. <a href="{{ route('frontend.sanpham') }}">Mua sắm ngay!</a></div>@endif
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var orderCode = document.getElementById('cancelOrderCode');
        var cancelForm = document.getElementById('cancelOrderForm');
        var baseUrl = '{{ route('user.donhang') }}';

        document.querySelectorAll('.cancel-order-button').forEach(function (button) {
            button.addEventListener('click', function () {
                var url = this.dataset.orderUrl;
                var code = this.dataset.orderCode;
                if (orderCode) {
                    orderCode.textContent = code;
                }
                if (cancelForm && url) {
                    cancelForm.action = url;
                }
            });
        });
    });
</script>
@endsection
