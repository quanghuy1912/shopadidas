@extends('layouts.frontend')

@section('title', 'Giỏ hàng của bạn')

@section('content')
<section class="breadcrumb-option py-4 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="breadcrumb__text">
                    <h4 class="fw-bold mb-1">Giỏ hàng của bạn</h4>
                    <div class="breadcrumb__links small text-uppercase text-muted">
                        <a href="{{ route('frontend.home') }}" class="text-decoration-none text-muted">Trang chủ</a>
                        <span class="mx-2">/</span>
                        <span class="text-dark fw-bold">Giỏ hàng</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="shopping-cart spad py-5">
    <div class="container">
        {{-- Lấy toàn bộ giỏ hàng để hiển thị --}}
        @php
            $cart = Cart::content();
            $resolveCartImage = function ($rawPath) {
                $rawPath = trim((string) ($rawPath ?? ''));
                $fallback = asset('public/img/logo-adidas.png');

                if ($rawPath === '') {
                    return $fallback;
                }

                $normalized = ltrim($rawPath, '/\\');

                if (str_starts_with($normalized, 'public/')) {
                    $normalized = preg_replace('#^public/#', '', $normalized);
                }

                if (str_starts_with($normalized, 'uploads/')) {
                    $storagePath = substr($normalized, strlen('uploads/'));
                    $localFile = storage_path('app/public/' . $storagePath);
                    if (file_exists($localFile)) {
                        return asset('public/storage/' . $storagePath);
                    }
                } else {
                    $localFile = public_path($normalized);
                    if (file_exists($localFile)) {
                        return asset('public/' . $normalized);
                    }
                }

                return $fallback;
            };
        @endphp

        @if(Cart::count() > 0)
        {{-- Thêm thông báo nếu có --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-5">
            <div class="col-lg-8">
                <form action="{{ route('frontend.giohang.capnhat') }}" method="post" id="form-capnhat-giohang">
                    @csrf
                    <div class="cart-list">
                        @foreach($cart as $item)
                            @php
                                $cartImageSrc = $resolveCartImage($item->options->image ?? '');
                            @endphp
                            <article class="cart-item-card" data-row-id="{{ $item->rowId }}">
                                <div class="cart-item-card__media">
                                    <img
                                        src="{{ $cartImageSrc }}"
                                        alt="{{ $item->name }}"
                                        class="w-100 h-100 object-fit-cover"
                                        onerror="this.onerror=null;this.src='{{ asset('public/img/logo-adidas.png') }}';">
                                </div>

                                <div class="cart-item-card__body">
                                    <div class="cart-item-card__main">
                                        <div class="cart-item-card__content">
                                            <h3 class="cart-item-card__title">{{ $item->name }}</h3>
                                            <div class="cart-item-card__meta">{{ $item->options->color ?? 'N/A' }}</div>
                                            <div class="cart-item-card__meta">Kích cỡ: {{ $item->options->size ?? 'N/A' }}</div>
                                            <div class="cart-item-card__status">Mặt hàng có sẵn mới nhất</div>
                                        </div>

                                        <div class="cart-item-card__tools">
                                            <a href="{{ route('frontend.giohang.xoa', ['row_id' => $item->rowId]) }}"
                                               class="cart-item-card__icon js-cart-remove"
                                               title="Xóa sản phẩm">
                                                <i class="fa fa-trash-o"></i>
                                            </a>
                                            <a href="javascript:void(0)" class="cart-item-card__icon" aria-label="Yêu thích">
                                                <i class="fa fa-heart-o"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="cart-item-card__footer">
                                        <div class="cart-item-card__qty">
                                            <a href="{{ route('frontend.giohang.giam', ['row_id' => $item->rowId]) }}" class="btn-update-qty text-secondary p-1 js-cart-qty-action">
                                                <i class="fa fa-minus" style="font-size: 10px;"></i>
                                            </a>

                                            <input type="number"
                                                   name="qty[{{ $item->rowId }}]"
                                                   value="{{ $item->qty }}"
                                                   min="1" max="10"
                                                   class="form-control border-0 bg-transparent text-center p-0 fw-bold text-dark js-cart-qty-input"
                                                   style="width: 40px; font-size: 14px;">

                                            <a href="{{ route('frontend.giohang.tang', ['row_id' => $item->rowId]) }}" class="btn-update-qty text-secondary p-1 js-cart-qty-action">
                                                <i class="fa fa-plus" style="font-size: 10px;"></i>
                                            </a>
                                        </div>

                                        <div class="cart-item-card__price js-cart-line-total">
                                            {{ number_format($item->price * $item->qty, 0, ',', '.') }}đ
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4 pt-2 border-top">
                        <a href="{{ route('frontend.sanpham') }}" class="text-decoration-none text-dark fw-bold">
                            <i class="fa fa-arrow-left me-2"></i> Tiếp tục mua sắm
                        </a>
                        <button type="submit" class="btn btn-dark py-2 px-4 rounded-pill fw-bold shadow-sm text-uppercase">
                            <i class="fa fa-sync me-2"></i> Cập nhật giỏ hàng
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="cart-summary bg-light p-4 rounded-3 h-100">
                    <h5 class="fw-bold mb-4">Mã giảm giá</h5>
                    <form action="{{ route('frontend.giohang.giamgia') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="ma_giam_gia" class="form-control border-0 shadow-sm" placeholder="Nhập mã coupon" required>
                            <button class="btn btn-dark shadow-sm" type="submit">Áp dụng</button>
                        </div>
                    </form>

                    <hr class="my-4 text-muted">

                    <h5 class="fw-bold mb-3">Tổng cộng</h5>
                    <ul class="list-unstyled mb-4">
                        <li class="d-flex justify-content-between mb-2 text-muted">
                            <span>Tạm tính</span>
                            <span id="cart-subtotal" class="fw-bold text-dark">{{ Cart::subtotal(0, ',', '.') }}đ</span>
                        </li>

                        @if(session()->has('coupon'))
                            <li class="d-flex justify-content-between mb-2 text-success">
                                <span>
                                    Giảm giá <small class="text-muted">({{ session()->get('coupon')['code'] }})</small>
                                    <a href="{{ route('frontend.giohang.xoagiamgia') }}" class="text-danger ms-1" title="Gỡ mã"><i class="fa fa-times-circle"></i></a>
                                </span>
                                <span id="coupon-amount">-{{ number_format(session()->get('coupon')['giam'], 0, ',', '.') }}đ</span>
                            </li>
                            @php
                                $subtotal = (float) Cart::subtotal(0, '', '');
                                $discount = (float) session()->get('coupon')['giam'];
                                $total = $subtotal - $discount;
                                $total = $total < 0 ? 0 : $total;
                            @endphp
                            <li class="d-flex justify-content-between mt-3 pt-3 border-top">
                                <span class="fs-5 fw-bold text-dark">Thanh toán</span>
                                <span class="fs-5 fw-bold text-danger" id="cart-total">{{ number_format($total, 0, ',', '.') }}đ</span>
                            </li>
                        @else
                            <li class="d-flex justify-content-between mt-3 pt-3 border-top">
                                <span class="fs-5 fw-bold text-dark">Thanh toán</span>
                                <span class="fs-5 fw-bold text-dark" id="cart-total">{{ Cart::subtotal(0, ',', '.') }}đ</span>
                            </li>
                        @endif
                    </ul>

                    <a href="{{ route('user.dathang') }}" class="btn btn-dark w-100 py-3 rounded-pill fw-bold shadow-sm text-uppercase" style="letter-spacing: 1px;">
                        Thanh toán
                    </a>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-5 my-5">
            <div class="mb-4">
                <i class="fa fa-shopping-bag text-muted opacity-25" style="font-size: 80px;"></i>
            </div>
            <h3 class="fw-bold">Giỏ hàng của bạn đang trống</h3>
            <p class="text-muted mb-4">Xin vui lòng ghé thăm cửa hàng và tiến hành chọn sản phẩm.</p>
            <a href="{{ route('frontend.home') }}" class="btn btn-dark rounded-pill px-5 py-3 fw-bold">
                Khám phá ngay
            </a>
        </div>
        @endif

    </div>
</section>

<style>
    .object-fit-cover { object-fit: cover; }
    .quantity-pill { background-color: #f8f9fa; }
    .cart-list {
        display: grid;
        gap: 24px;
    }
    .cart-item-card {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        gap: 0;
        border: 1px solid #111;
        background: #fff;
    }
    .cart-item-card__media {
        min-height: 238px;
        background: #f4f4f4;
    }
    .cart-item-card__body {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 18px 18px 16px;
    }
    .cart-item-card__main {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
    }
    .cart-item-card__title {
        margin: 0 0 10px;
        color: #111;
        font-size: 19px;
        font-weight: 500;
        line-height: 1.45;
    }
    .cart-item-card__meta {
        color: #111;
        font-size: 15px;
        line-height: 1.5;
    }
    .cart-item-card__status {
        margin-top: 10px;
        color: #e28b16;
        font-size: 15px;
        font-weight: 700;
    }
    .cart-item-card__tools {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
        min-width: 24px;
    }
    .cart-item-card__icon {
        color: #444;
        font-size: 24px;
        line-height: 1;
    }
    .cart-item-card__footer {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 16px;
        margin-top: 24px;
    }
    .cart-item-card__qty {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        width: 126px;
        height: 48px;
        padding: 0 10px;
        border: 1px solid #9b9b9b;
        background: #fff;
    }
    .cart-item-card__price {
        color: #111;
        font-size: 17px;
        font-weight: 700;
        white-space: nowrap;
    }

    .btn-update-qty {
        transition: all 0.2s;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-update-qty:hover {
        background-color: #fff;
        color: #000 !important;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .btn-remove-x {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background-color: #fff;
        color: #999;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .btn-remove-x:hover {
        background-color: #dc3545;
        color: #fff !important;
        transform: rotate(90deg);
        cursor: pointer;
    }
    @media (min-width: 992px) {
        .cart-summary {
            position: sticky;
            top: 20px;
        }
    }
    @media (max-width: 767.98px) {
        .cart-item-card {
            grid-template-columns: 1fr;
        }
        .cart-item-card__media {
            min-height: 220px;
        }
        .cart-item-card__footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cartList = document.querySelector('.cart-list');
    if (!cartList) return;

    const subtotalEl = document.getElementById('cart-subtotal');
    const totalEl = document.getElementById('cart-total');

    function updateCartSummary(data) {
        if (subtotalEl && data.total) subtotalEl.textContent = data.total;
        if (totalEl && data.grand_total) totalEl.textContent = data.grand_total;
    }

    async function sendCartRequest(url) {
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();
        if (!response.ok || data.status !== 'success') {
            throw new Error(data.message || 'Không thể cập nhật giỏ hàng.');
        }

        return data;
    }

    cartList.addEventListener('click', async function (event) {
        const qtyAction = event.target.closest('.js-cart-qty-action');
        const removeAction = event.target.closest('.js-cart-remove');

        if (!qtyAction && !removeAction) return;

        event.preventDefault();

        const action = qtyAction || removeAction;
        const card = action.closest('.cart-item-card');
        if (!card) return;

        try {
            card.style.opacity = '0.6';
            const data = await sendCartRequest(action.href);

            if (qtyAction) {
                const qtyInput = card.querySelector('.js-cart-qty-input');
                const lineTotal = card.querySelector('.js-cart-line-total');

                if (qtyInput && typeof data.qty !== 'undefined') qtyInput.value = data.qty;
                if (lineTotal && data.subtotal) lineTotal.textContent = data.subtotal;
                updateCartSummary(data);
            }

            if (removeAction) {
                card.remove();
                updateCartSummary(data);

                if (data.empty) {
                    window.location.reload();
                }
            }

        } catch (error) {
            alert(error.message || 'Không thể cập nhật giỏ hàng.');
        } finally {
            if (document.body.contains(card)) {
                card.style.opacity = '1';
            }
        }
    });
});
</script>
@endsection
