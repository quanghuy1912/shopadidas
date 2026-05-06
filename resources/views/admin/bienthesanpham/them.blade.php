@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Nhập kho Biến thể (Size/Màu)</div>
    <div class="card-body">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.bienthesanpham.them') }}" method="post">
            @csrf

            <!-- Chọn Sản phẩm -->
            <div class="mb-3">
                <label class="form-label">Sản phẩm <span class="text-danger">*</span></label>
                <select class="form-select @error('sanpham_id') is-invalid @enderror" name="sanpham_id" required>
                    <option value="">-- Chọn sản phẩm --</option>
                    @foreach($sanpham as $sp)
                        <!-- Dùng old() để giữ lại giá trị đã chọn -->
                        <option value="{{ $sp->id }}" {{ old('sanpham_id') == $sp->id ? 'selected' : '' }}>
                            [{{ $sp->DanhMuc->ten_danhmuc ?? 'N/A' }}] {{ $sp->ten_san_pham }} - {{ number_format($sp->don_gia) }}d
                        </option>
                    @endforeach
                </select>
                @error('sanpham_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <!-- Chọn Size -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kích cỡ (Size)</label>
                    <select class="form-select @error('kichco_id') is-invalid @enderror" name="kichco_id" required>
                        @foreach($kichco as $kc)
                            <option value="{{ $kc->id }}" {{ old('kichco_id') == $kc->id ? 'selected' : '' }}>
                                {{ $kc->ten_kich_co }}
                            </option>
                        @endforeach
                    </select>
                    @error('kichco_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Chọn Màu -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Màu sắc</label>
                    <select class="form-select @error('mausac_id') is-invalid @enderror" name="mausac_id" required>
                        @foreach($mausac as $ms)
                            <option value="{{ $ms->id }}" {{ old('mausac_id') == $ms->id ? 'selected' : '' }}>
                                {{ $ms->ten_mau }}
                            </option>
                        @endforeach
                    </select>
                    @error('mausac_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <!-- Số lượng nhập kho -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Số lượng tồn kho</label>
                    <input type="number" class="form-control @error('so_luong_ton') is-invalid @enderror" name="so_luong_ton" value="{{ old('so_luong_ton') }}" required min="0" placeholder="Ví dụ: 100">
                    @error('so_luong_ton')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Mã SKU -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mã SKU (Tùy chọn)</label>
                    <input type="text" class="form-control" name="sku" value="{{ old('sku') }}" placeholder="Mã quản lý kho">
                </div>
            </div>

            <button type="submit" class="btn btn-success"><i class="fa-solid fa-boxes-stacked"></i> Nhập kho</button>
        </form>
    </div>
</div>
@endsection
