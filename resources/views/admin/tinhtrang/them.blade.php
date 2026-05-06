@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Thêm trạng thái mới</div>
    <div class="card-body">
        <form action="{{ route('admin.tinhtrang.them') }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tên trạng thái (Ví dụ: Đang giao, Đã hủy...)</label>
                <input type="text" class="form-control @error('ten_tinh_trang') is-invalid @enderror" name="ten_tinh_trang" required />
                @error('ten_tinh_trang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
        </form>
    </div>
</div>
@endsection