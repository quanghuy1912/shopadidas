@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Danh sách mã giảm giá</span>
        <a href="{{ route('admin.magiamgia.them') }}" class="btn btn-primary btn-sm">Thêm mới</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Giá trị giảm</th>
                    <th>SL còn lại</th>
                    <th>Hành động</th>
                    <th class="text-center" width="10%">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($magiamgia as $m)
                <tr>
                    <td class="fw-bold text-success">{{ $m->ma_code }}</td>
                    
                    <td>{{ number_format($m->gia_tri_giam) }}đ</td>
                    
                    <td>
                        @if($m->so_luong_cho_phep > 0)
                            {{ $m->so_luong_cho_phep - $m->so_luong_da_dung }} / {{ $m->so_luong_cho_phep }}
                        @else
                            <span class="badge bg-info">Không giới hạn</span>
                        @endif
                    </td>
                    
                    <td>
                        @if($m->ngay_ket_thuc)
                            {{ date('d/m/Y', strtotime($m->ngay_ket_thuc)) }}
                            @if(\Carbon\Carbon::now()->gt($m->ngay_ket_thuc))
                                <span class="badge bg-danger">Hết hạn</span>
                            @endif
                        @else
                            <span class="text-muted">Không thời hạn</span>
                        @endif
                    </td>
                    
                    <td class="text-center">
                        <!-- Nút Sửa -->
                        <a href="{{ route('admin.magiamgia.sua', ['id' => $m->id]) }}" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-edit"></i>
                        </a>
                        <!-- Nút Xóa -->
                        <a href="{{ route('admin.magiamgia.xoa', ['id' => $m->id]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Xóa?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection