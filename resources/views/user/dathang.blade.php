@extends('layouts.frontend')

@section('title', 'Thanh toán')
@if ($errors->any())
<div class="alert alert-danger">
    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
@section('content')
<section class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text">
                    <h4>Thanh toán</h4>
                    <div class="breadcrumb__links"><a href="{{ route('frontend.home') }}">Trang chủ</a><a href="{{ route('frontend.giohang') }}">Giỏ hàng</a><span>Thanh toán</span></div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="checkout spad">
    <div class="container">
        <div class="checkout__form">
            <form action="{{ route('user.dathang') }}" method="POST">@csrf<div class="row">
                    <div class="col-lg-8 col-md-6">
                        <h6 class="checkout__title">Thông tin giao hàng</h6>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="checkout__input">
                                    <p>Họ và tên người nhận<span>*</span></p><input type="text" name="name" value="{{ Auth::user()->name }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="checkout__input">
                            <p>Địa chỉ nhận hàng<span>*</span></p><input type="text" name="dia_chi_giao_hang" placeholder="Số nhà, tên đường, phường/xã, quận/huyện..." required class="checkout__input__add">
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Số điện thoại<span>*</span></p><input type="text" name="dien_thoai_giao_hang" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Email<span>*</span></p><input type="text" name="email" value="{{ Auth::user()->email }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="checkout__order">
                            <h4 class="order__title">Đơn hàng của bạn</h4>
                            <div class="checkout__order__products">Sản phẩm <span>Tổng</span></div>
                            <ul class="checkout__total__products">@foreach(Cart::content() as $item)<li>{{ $item->name }} (x{{ $item->qty }}) <span>{{ number_format($item->price * $item->qty) }}đ</span></li>@endforeach</ul>@php $raw_subtotal = Cart::subtotal(0, '', ''); $subtotal = (float) $raw_subtotal; $discount = 0; if(session()->has('coupon')) { $discount = session()->get('coupon')['giam']; } $total = $subtotal - $discount; if($total < 0) $total=0; @endphp<ul class="checkout__total__all">
                                <li>Tạm tính <span>{{ number_format($subtotal) }}đ</span></li>@if($discount > 0)<li class="text-success">Giảm giá <span>-{{ number_format($discount) }}đ</span></li>@endif<li>Thành tiền <span>{{ number_format($total) }}đ</span></li>
                                </ul>
                                <p>Vui lòng kiểm tra kỹ thông tin trước khi đặt hàng. Thanh toán khi nhận hàng (COD).</p><button type="submit" class="site-btn">XÁC NHẬN ĐẶT HÀNG</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection