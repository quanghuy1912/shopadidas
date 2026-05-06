@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-palette"></i> Danh sách Màu sắc</span>
        <a href="{{ route('admin.mausac.them') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Thêm mới</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="45%">Tên màu</th>
                    <th width="40%">Mã màu (Hex)</th>
                    <th width="5%">Sửa</th>
                    <th width="5%">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mausac as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->ten_mau }}</td>
                    <td>
                        <span style="background-color: {{ $item->ma_mau }}; padding: 2px 15px; border: 1px solid #ccc; margin-right: 5px;"></span>
                        {{ $item->ma_mau }}
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.mausac.sua', ['id' => $item->id]) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.mausac.xoa', ['id' => $item->id]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Xóa màu này?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection