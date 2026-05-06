<x-mail::message>
# Xin chào {{ $donhang->User->name }}!
Xin cảm ơn bạn đã đặt hàng tại {{ config('app.name') }}.

## Thông tin giao hàng:
* **Điện thoại:** {{ $donhang->dien_thoai_giao_hang }}
* **Địa chỉ:** {{ $donhang->dia_chi_giao_hang }}

## Chi tiết đơn hàng:
<x-mail::table>
| # | Sản phẩm | SL | Đơn giá | Thành tiền |
|:--|:---------|:---|:--------|:-----------|
@php $tongtien = 0; @endphp
@foreach ($donhang->DonHang_ChiTiet as $chitiet)
@php $tongtien += $chitiet->so_luong_ban * $chitiet->don_gia_ban; @endphp
| {{ $loop->iteration }} | {{ $chitiet->SanPham->ten_san_pham ?? 'SP' }} | {{ $chitiet->so_luong_ban }} | {{ number_format($chitiet->don_gia_ban) }}d | {{ number_format($chitiet->so_luong_ban * $chitiet->don_gia_ban) }}d |
@endforeach
| | | | **Tổng cộng** | **{{ number_format($tongtien) }}d** |
</x-mail::table>

Trân trọng,<br>
{{ config('app.name') }}
</x-mail::message>
