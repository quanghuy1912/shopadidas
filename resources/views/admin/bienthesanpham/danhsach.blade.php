@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-boxes-stacked"></i> Quản lý Tồn kho (Biến thể)</span>
        <a href="{{ route('admin.bienthesanpham.them') }}" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Nhập kho
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th>Sản phẩm</th>
                    <th width="10%">Size</th>
                    <th width="10%">Màu</th>
                    <th width="15%">Số lượng tồn</th>
                    <th width="15%">SKU</th>
                    <th width="5%" class="text-center">Sửa</th>
                    <th width="5%" class="text-center">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bienthe as $bt)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bt->SanPham->ten_san_pham ?? 'N/A' }}</td>
                    <td><span class="badge bg-secondary">{{ $bt->KichCo->ten_kich_co ?? 'N/A' }}</span></td>
                    <td>
                        @if(isset($bt->MauSac->ma_mau))
                            <span style="color: {{ $bt->MauSac->ma_mau }}; filter: brightness(0.8);">
                                <i class="fa-solid fa-square"></i>
                            </span>
                        @endif
                        {{ $bt->MauSac->ten_mau ?? 'N/A' }}
                    </td>
                    <td class="text-end fw-bold">{{ number_format($bt->so_luong_ton) }}</td>
                    <td>{{ $bt->sku }}</td>

                    <td class="text-center">
                        <a href="{{ route('admin.bienthesanpham.sua', ['id' => $bt->id]) }}" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.bienthesanpham.xoa', ['id' => $bt->id]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa biến thể này?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">{{ $bienthe->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
