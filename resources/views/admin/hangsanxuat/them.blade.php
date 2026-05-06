@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Thêm hãng sản xuất</div>
    <div class="card-body">
        {{-- QUAN TRỌNG: Thêm enctype="multipart/form-data" d? upload file --}}
        <form action="{{ route('admin.hangsanxuat.them') }}" method="post" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Tên hãng <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('ten_hang') is-invalid @enderror" name="ten_hang" value="{{ old('ten_hang') }}" required />
                @error('ten_hang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Input Hình ảnh --}}
            <div class="mb-3">
                <label class="form-label">Hình ảnh (Logo)</label>
                {{-- Sử dụng type="file" thay cho type="text" và name="hinhanh" --}}
                <input type="file" class="form-control @error('hinhanh') is-invalid @enderror" name="hinhanh" />
                
                @error('hinhanh')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu vào CSDL</button>
        </form>
    </div>
</div>
@endsection