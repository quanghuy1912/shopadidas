@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Cập nhật Hãng sản xuất</div>
    <div class="card-body">
        {{-- 1. Thêm enctype để gửi file --}}
        <form action="{{ route('admin.hangsanxuat.sua', ['id' => $hangsanxuat->id]) }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tên hãng <span class="text-danger">*</span></label>
                {{-- Sử dụng old() để giữ lại dữ liệu khi validation lỗi --}}
                <input type="text" class="form-control @error('ten_hang') is-invalid @enderror" name="ten_hang" value="{{ old('ten_hang', $hangsanxuat->ten_hang) }}" required />
                @error('ten_hang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- 2. Phần Hình ảnh (Mới thêm vào) --}}
            <div class="mb-3">
                <label class="form-label">Hình ảnh (Logo)</label>

                {{-- Kiểm tra và hiển thị ảnh cũ --}}
                @if(!empty($hangsanxuat->hinh_anh))
                    <div class="mb-2">
                        @php
                            $brandImageSrc = str_starts_with($hangsanxuat->hinh_anh, 'uploads/') ? asset('public/storage/' . $hangsanxuat->hinh_anh) :
                                             (str_starts_with($hangsanxuat->hinh_anh, 'img/') ? asset('public/' . $hangsanxuat->hinh_anh) :
                                             (str_starts_with($hangsanxuat->hinh_anh, 'public/img/') ? asset($hangsanxuat->hinh_anh) : ''));
                        @endphp
                        <img src="{{ $brandImageSrc }}" width="100" class="img-thumbnail" />
                        <span class="d-block small text-danger">Bỏ trống ở bên dưới nếu muốn giữ nguyên ảnh cũ.</span>
                    </div>
                @endif

                {{-- Ô chọn file mới --}}
                <input type="file" class="form-control @error('hinhanh') is-invalid @enderror" name="hinhanh" />

                @error('hinhanh')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Cập nhật</button>
        </form>
    </div>
</div>
@endsection
