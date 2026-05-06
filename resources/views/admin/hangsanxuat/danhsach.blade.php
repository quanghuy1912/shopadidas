@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-copyright"></i> Danh sách hãng sản xuất</span>
        <a href="{{ route('admin.hangsanxuat.them') }}" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Thêm mới
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="10%" class="text-center">Hình ảnh</th> 
                    <th width="35%">Tên hãng</th>
                    <th width="35%">Slug (Tên không dấu)</th>
                    <th width="5%" class="text-center">Sửa</th>
                    <th width="5%" class="text-center">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($hangsanxuat as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    
                    <td class="text-center align-middle">
                        @if(!empty($item->hinh_anh))
                            @php
                                $brandListImageSrc = str_starts_with($item->hinh_anh, 'uploads/') ? asset('public/storage/' . $item->hinh_anh) :
                                                     (str_starts_with($item->hinh_anh, 'img/') ? asset('public/' . $item->hinh_anh) :
                                                     (str_starts_with($item->hinh_anh, 'public/img/') ? asset($item->hinh_anh) : ''));
                            @endphp
                            <img src="{{ $brandListImageSrc }}" width="60" class="img-thumbnail" alt="{{ $item->ten_hang }}" />
                        @else
                            <span class="badge bg-secondary">Không có ảnh</span>
                        @endif
                    </td>

                    <td class="align-middle">{{ $item->ten_hang }}</td>
                    <td class="align-middle">{{ $item->slug }}</td>
                    
                    <td class="text-center align-middle">
                        <a href="{{ route('admin.hangsanxuat.sua', ['id' => $item->id]) }}" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                    </td>
                    <td class="text-center align-middle">
                        <a href="{{ route('admin.hangsanxuat.xoa', ['id' => $item->id]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa hãng này?')">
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
