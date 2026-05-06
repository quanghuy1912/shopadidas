@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-file-invoice-dollar"></i> Danh sách Đơn hàng</span>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Khách hàng</th>
                    <th width="50%">Thông tin giao hàng & Chi tiết</th>
                    <th width="15%">Ngày đặt</th>
                    <th width="10%">Tình trạng</th>
                    <th width="5%">Sửa</th>
                    <th width="5%">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($donhang as $value)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $value->User->name ?? 'Khách vãng lai' }}</strong><br>
                        <small>{{ $value->User->email ?? '' }}</small>
                    </td>

                    <td>
                        {{-- SỬA TÊN CỘT ĐÚNG VỚI DATABASE --}}
                        <div class="mb-2">
                            <span class="d-block">
                                <i class="fa-solid fa-phone me-1 text-muted"></i>
                                {{ $value->dien_thoai_giao_hang }}
                            </span>
                            <span class="d-block">
                                <i class="fa-solid fa-map-marker-alt me-1 text-muted"></i>
                                {{ $value->dia_chi_giao_hang }}
                            </span>
                        </div>

                        <span class="d-block fw-bold mb-1"></span>
                        <table class="table table-bordered table-sm mb-0 bg-white">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $tongtien = 0; @endphp
                                @foreach ($value->DonHang_ChiTiet as $chitiet)
                                    @php
                                        // SỬA TÊN CỘT: so_luong_ban, don_gia_ban
                                        $thanhtien = $chitiet->so_luong_ban * $chitiet->don_gia_ban;
                                        $tongtien += $thanhtien;
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $chitiet->BienTheSanPham->SanPham->ten_san_pham ?? 'SP N/A' }}
                                            <br>
                                            <small class="text-muted">
                                                ({{ $chitiet->BienTheSanPham->KichCo->ten_kich_co ?? '-' }} /
                                                 {{ $chitiet->BienTheSanPham->MauSac->ten_mau ?? '-' }})
                                            </small>
                                        </td>
                                        <td class="text-center">{{ $chitiet->so_luong_ban }}</td>
                                        <td class="text-end">{{ number_format($chitiet->don_gia_ban) }}d</td>
                                        <td class="text-end">{{ number_format($thanhtien) }}d</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Tổng tiền:</td>
                                    <td class="text-end fw-bold text-danger">{{ number_format($tongtien) }}d</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>

                    <td>{{ $value->created_at->format('d/m/Y H:i') }}</td>
                    @php
                        $adminStatusClass = 'bg-secondary text-white';
                        $adminStatusCode = $value->TrangThaiDonHang->ma ?? '';
                        if ($adminStatusCode === 'pending') {
                            $adminStatusClass = 'bg-info text-dark';
                        } elseif ($adminStatusCode === 'confirmed') {
                            $adminStatusClass = 'bg-warning text-dark';
                        } elseif ($adminStatusCode === 'shipping') {
                            $adminStatusClass = 'bg-primary text-white';
                        } elseif ($adminStatusCode === 'completed') {
                            $adminStatusClass = 'bg-success text-white';
                        } elseif ($adminStatusCode === 'cancelled') {
                            $adminStatusClass = 'bg-danger text-white';
                        }
                    @endphp
                    <td>
                        <span class="badge {{ $adminStatusClass }}">
                            {{ $value->TrangThaiDonHang->ten_trang_thai ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.donhang.sua', ['id' => $value->id]) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-edit"></i></a>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.donhang.xoa', ['id' => $value->id]) }}" onclick="return confirm('Xóa?')" class="btn btn-info btn-sm"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">{{ $donhang->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
