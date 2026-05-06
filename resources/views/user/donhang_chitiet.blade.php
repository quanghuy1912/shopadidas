@extends('layouts.frontend')

@section('title', 'Chi tiết đơn hàng #' . $donhang->id)

@section('content')
<section class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text">
                    <h4>Chi tiết đơn hàng #{{ $donhang->id }}</h4>
                    <div class="breadcrumb__links">
                        <a href="{{ route('frontend.home') }}">Trang chủ</a>
                        <a href="{{ route('user.donhang') }}">Lịch sử đơn hàng</a>
                        <span>#{{ $donhang->id }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="checkout spad">
    <div class="container">
        <div class="checkout__form">
            @php
                $resolveOrderImage = function ($rawPath) {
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
            <div class="row">
                <div class="col-lg-12">
                    <h6 class="checkout__title">Thông tin đơn hàng </h6>

                    <div class="row mb-4 bg-light p-4 rounded">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Người nhận:</strong> {{ Auth::user()->name }}</p>
                            <p class="mb-1"><strong>Số điện thoại:</strong> {{ $donhang->dien_thoai_giao_hang ?? $donhang->dienthoaigiaohang ?? '---' }}</p>
                            <p class="mb-1"><strong>Địa chỉ:</strong> {{ $donhang->dia_chi_giao_hang ?? $donhang->diachigiaohang ?? '---' }}</p>
                        </div>
                        <div class="col-md-6 text-md-right">
                            <p class="mb-1"><strong>Ngày đặt:</strong> {{ $donhang->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <style>
                        .order-container {
                            background: #fff;
                            border: 1px solid #e9ecef;
                            border-radius: 18px;
                            padding: 20px;
                            margin-bottom: 20px;
                        }
                        .status-bar {
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            gap: 12px;
                        }
                        .status-item {
                            flex: 1;
                            text-align: center;
                            padding: 12px 10px 8px;
                        }
                        .status-item .icon {
                            display: inline-flex;
                            width: 38px;
                            height: 38px;
                            border-radius: 50%;
                            background: #f1f3f5;
                            justify-content: center;
                            align-items: center;
                            font-size: 18px;
                            margin: 0 auto 8px;
                        }
                        .status-item.active .icon {
                            background: #dc3545;
                            color: #fff;
                        }
                        .status-item.inactive .icon {
                            opacity: 0.35;
                        }
                        .status-item p {
                            margin: 0 0 10px;
                            color: #495057;
                            font-weight: 600;
                            font-size: 14px;
                        }
                        .status-item.active p {
                            color: #212529;
                        }
                        .status-item .line {
                            width: 100%;
                            height: 3px;
                            border-radius: 10px;
                            background: #dee2e6;
                            margin: 0 auto;
                        }
                        .status-item.active .line {
                            background: #dc3545;
                        }
                        .status-content {
                            background: #f8f9fa;
                            border-radius: 14px;
                            padding: 22px 18px;
                            margin-top: 18px;
                        }
                        .status-content .main-status {
                            font-size: 30px;
                            margin-bottom: 10px;
                            letter-spacing: 1px;
                        }
                        .cancel-info {
                            display: flex;
                            align-items: center;
                            gap: 10px;
                            flex-wrap: wrap;
                            color: #495057;
                        }
                        .cancel-info .date {
                            font-weight: 700;
                            color: #212529;
                        }
                    </style>

                    @php
                        $currentCode = $donhang->TrangThaiDonHang->ma ?? 'pending';
                        if ($currentCode === 'cancelled') {
                            $statusSteps = [
                                ['label' => 'Đang xử lý', 'icon' => '🕒', 'active' => false],
                                ['label' => 'Đã huỷ', 'icon' => '🚫', 'active' => true],
                            ];
                        } else {
                            $sequence = [
                                ['code' => 'pending', 'label' => 'Chờ xác nhận', 'icon' => '🕒'],
                                ['code' => 'confirmed', 'label' => 'Đã xác nhận', 'icon' => '✅'],
                                ['code' => 'shipping', 'label' => 'Đang giao', 'icon' => '🚚'],
                                ['code' => 'completed', 'label' => 'Hoàn thành', 'icon' => '🏁'],
                            ];
                            $index = collect($sequence)->pluck('code')->search($currentCode);
                            if ($index === false) {
                                $index = 0;
                            }
                            $nextIndex = min($index + 1, count($sequence) - 1);
                            $statusSteps = [
                                ['label' => $sequence[$index]['label'], 'icon' => $sequence[$index]['icon'], 'active' => true],
                                ['label' => $sequence[$nextIndex]['label'], 'icon' => $sequence[$nextIndex]['icon'], 'active' => false],
                            ];
                        }
                    @endphp

                    <div class="order-container">
                        <div class="status-bar">
                            @foreach($statusSteps as $item)
                                <div class="status-item {{ $item['active'] ? 'active' : 'inactive' }}">
                                    <span class="icon">{{ $item['icon'] }}</span>
                                    <p>{{ $item['label'] }}</p>
                                    <div class="line"></div>
                                </div>
                            @endforeach
                        </div>
                        <div class="status-content">
                            <h1 class="main-status">{{ strtoupper($donhang->TrangThaiDonHang->ten_trang_thai ?? 'Đang xử lý') }}</h1>
                            @if($currentCode === 'cancelled')
                                <div class="cancel-info">
                                    <p>Đã huỷ vào:</p>
                                    <p class="date">{{ $donhang->updated_at->format('d/m/Y H:i') }}</p>
                                </div>
                            @else
                                <div class="cancel-info">
                                    <p>Trạng thái hiện tại của đơn hàng.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <h6 class="checkout__title">Danh sách đơn hàng</h6>

                    <div class="shopping__cart__table">
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">Size</th>
                                    <th class="text-center">Màu</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                    $chiTietList = $donhang->DonHang_ChiTiet ?? $donhang->DonHangChiTiet;
                                @endphp

                                @foreach($chiTietList as $item)
                                    @php
                                        $bienthe = $item->BienTheSanPham;
                                        $sanpham = $bienthe->SanPham ?? null;
                                        $size = $bienthe->KichCo->ten_kich_co ?? $bienthe->KichCo->tenkichco ?? '-';
                                        $color = $bienthe->MauSac->ten_mau ?? $bienthe->MauSac->tenmau ?? $bienthe->MauSac->tenmausac ?? '-';
                                        $thanhtien = $item->so_luong_ban * $item->don_gia_ban;
                                        $total += $thanhtien;
                                        $tenSanPham = $sanpham->tensanpham ?? $sanpham->ten_san_pham ?? 'San pham da ngung kinh doanh';
                                        $imageName = $sanpham->hinh_anh ?? $sanpham->hinhanh ?? '';
                                        $imagePath = $resolveOrderImage($imageName);
                                    @endphp
                                    <tr>
                                        <td class="product__cart__item">
                                            <div class="product__cart__item__pic" style="width: 60px; float: left; margin-right: 20px;">
                                                <img src="{{ $imagePath }}" alt="{{ $tenSanPham }}" class="w-100 h-100 object-fit-cover" onerror="this.onerror=null;this.src='{{ asset('/img/logo-adidas.png') }}';">
                                            </div>
                                            <div class="product__cart__item__text" style="overflow: hidden;">
                                                <h6 class="font-weight-bold text-dark" style="margin-bottom: 5px;">{{ $tenSanPham }}</h6>
                                                
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">{{ $size }}</td>
                                        <td class="text-center align-middle">{{ $color }}</td>
                                        <td class="text-center align-middle"><strong>{{ $item->so_luong_ban }}</strong></td>
                                        <td class="text-end align-middle">{{ number_format($item->don_gia_ban) }}đ</td>
                                        <td class="text-end align-middle font-weight-bold">{{ number_format($thanhtien) }}đ</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-right font-weight-bold text-uppercase" style="padding-right: 20px; text-align: right;">Tổng thanh toán:</td>
                                    <td class="text-end text-danger font-weight-bold fs-5">{{ number_format($total) }}đ</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="row mt-4">
                        <div class="col-lg-12">
                            <a href="{{ route('user.donhang') }}" class="site-btn" style="background-color: #111;">
                                <i class="fa fa-arrow-left mr-2"></i> Quay lại danh sách
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
