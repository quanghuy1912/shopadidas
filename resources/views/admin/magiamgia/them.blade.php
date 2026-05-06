@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Tạo mã giảm giá</div>
    <div class="card-body">
        <form action="{{ route('admin.magiamgia.them') }}" method="post">
            @csrf
            <div class="mb-3">
                <label>Mã Code (Ví dụ: TET2025) <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('ma_code') is-invalid @enderror" name="ma_code" value="{{ old('ma_code') }}" required>
                @error('ma_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Giá trị giảm (VNĐ hoặc %)</label>
                    <input type="number" class="form-control @error('gia_tri_giam') is-invalid @enderror" name="gia_tri_giam" value="{{ old('gia_tri_giam') }}" required min="0">
                    @error('gia_tri_giam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Số lượng cho phép</label>
                    <input type="number" class="form-control" name="so_luong_cho_phep" value="{{ old('so_luong_cho_phep', 100) }}" min="1">
                </div>
            </div>
            <div class="mb-3">
                <label>Ngày hết hạn</label>
                <input type="date" class="form-control" name="ngay_ket_thuc" value="{{ old('ngay_ket_thuc') }}">
            </div>
            <button type="submit" class="btn btn-primary">Tạo mã </button>
        </form>
    </div>
</div>
@endsection