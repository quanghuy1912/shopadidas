@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Sửa Màu sắc</div>
    <div class="card-body">
        <form action="{{ route('admin.mausac.sua', ['id' => $mausac->id]) }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tên màu</label>
                <input type="text" class="form-control @error('ten_mau') is-invalid @enderror" name="ten_mau" value="{{ $mausac->ten_mau }}" required />
                @error('ten_mau')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Chọn màu</label>
                <input type="color" class="form-control form-control-color" name="ma_mau" value="{{ $mausac->ma_mau }}">
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
</div>
@endsection
