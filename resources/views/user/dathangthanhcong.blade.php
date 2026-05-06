@extends('layouts.frontend')

@section('title', 'Đặt hàng thành công')

@section('content')
    <section class="checkout spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="checkout__order">
                        <i class="fa fa-check-circle text-success" style="font-size: 60px; margin-bottom: 20px;"></i>
                        <h4 class="text-success">ĐẶT HÀNG THÀNH CÔNG!</h4>
                        <p class="mb-4">Cảm ơn bạn đã mua sắm tại Shop Quần Áo. Đơn hàng của bạn đang được xử lý.</p>

                        <a href="{{ route('frontend.home') }}" class="site-btn">Tiếp tục mua sắm</a>
                        <a href="{{ route('user.donhang') }}" class="site-btn" style="background-color: #333;">Xem đơn hàng</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
