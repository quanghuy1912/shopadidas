@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Sửa Trạng thái</div>
    <div class="card-body">
        <form action="{{ route('admin.tinhtrang.sua', ['id' => $tinhtrang->id]) }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tên trạng thái</label>
                <input type="text" class="form-control @error('ten_tinh_trang') is-invalid @enderror" name="ten_tinh_trang" value="{{ $tinhtrang->ten_tinh_trang }}" required />
                @error('ten_tinh_trang')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
</div>
@endsection