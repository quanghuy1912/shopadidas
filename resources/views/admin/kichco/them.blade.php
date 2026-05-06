@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Thêm kích cở</div>
    <div class="card-body">
        <form action="{{ route('admin.kichco.them') }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tên kích cở (Ví dụ: S, M, 39, 40...)</label>
                <input type="text" class="form-control @error('ten_kich_co') is-invalid @enderror" name="ten_kich_co" required />
                @error('ten_kich_co')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
        </form>
    </div>
</div>
@endsection