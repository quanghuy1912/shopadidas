@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-ruler"></i> Danh sách kích cở</span>
        <a href="{{ route('admin.kichco.them') }}" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Thêm mới
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="85%">Tên kích cở</th>
                    <th width="5%">Sửa</th>
                    <th width="5%">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kichco as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->ten_kich_co }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.kichco.sua', ['id' => $item->id]) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.kichco.xoa', ['id' => $item->id]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Xóa size này?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection