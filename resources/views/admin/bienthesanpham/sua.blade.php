@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="fa-solid fa-pen-to-square"></i> Cập nhật Tồn kho Biến thể
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            Sản phẩm: <strong>{{ $bienthe->SanPham->ten_san_pham ?? 'N/A' }}</strong> -
            Size: <strong>{{ $bienthe->KichCo->ten_kich_co ?? 'N/A' }}</strong> -
            Màu: <strong>{{ $bienthe->MauSac->ten_mau ?? 'N/A' }}</strong>
        </div>

        <form action="{{ route('admin.bienthesanpham.sua', ['id' => $bienthe->id]) }}" method="post">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Số lượng tồn kho mới <span class="text-danger">*</span></label>
                    <input type="number"
                           class="form-control @error('so_luong_ton') is-invalid @enderror"
                           name="so_luong_ton"
                           value="{{ old('so_luong_ton', $bienthe->so_luong_ton) }}"
                           required min="0"
                           placeholder="Nhập số lượng mới">
                    @error('so_luong_ton')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Mã SKU (Tùy chọn)</label>
                    <input type="text"
                           class="form-control @error('sku') is-invalid @enderror"
                           name="sku"
                           value="{{ old('sku', $bienthe->sku) }}"
                           placeholder="Mã quản lý kho">
                     @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Cập nhật
                </button>
                <a href="{{ route('admin.bienthesanpham') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
