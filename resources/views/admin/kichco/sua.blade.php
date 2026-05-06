@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Sửa Kích cỡ</div>
    <div class="card-body">
        <form action="{{ route('admin.kichco.sua', ['id' => $kichco->id]) }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tên kích cỡ</label>
                <input type="text" class="form-control @error('ten_kich_co') is-invalid @enderror" name="ten_kich_co" value="{{ $kichco->ten_kich_co }}" required />
                @error('ten_kich_co')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
</div>
@endsection
