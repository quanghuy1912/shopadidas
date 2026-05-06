@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Thêm mà sắc</div>
    <div class="card-body">
        <form action="{{ route('admin.mausac.them') }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tên màu</label>
                <input type="text" class="form-control @error('ten_mau') is-invalid @enderror" name="ten_mau" required />
                @error('ten_mau')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Chọn màu</label>
                <input type="color" class="form-control form-control-color" name="ma_mau" value="#000000" title="Chọn màu của bạn">
            </div>
            <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
        </form>
    </div>
</div>
@endsection