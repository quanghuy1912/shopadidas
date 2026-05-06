@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Sửa đơn hàng #{{ $donhang->id }}</div>
    <div class="card-body">
        <form action="{{ route('admin.donhang.sua', ['id' => $donhang->id]) }}" method="post">
            @csrf

            <div class="mb-3">
                <label class="form-label">Khách hàng</label>
                <input type="text" class="form-control" value="{{ $donhang->User->name ?? '' }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Điện thoại giao hàng <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('dien_thoai_giao_hang') is-invalid @enderror"
                       name="dien_thoai_giao_hang"
                       value="{{ old('dien_thoai_giao_hang', $donhang->dien_thoai_giao_hang) }}" required />
                @error('dien_thoai_giao_hang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('dia_chi_giao_hang') is-invalid @enderror"
                       name="dia_chi_giao_hang"
                       value="{{ old('dia_chi_giao_hang', $donhang->dia_chi_giao_hang) }}" required />
                @error('dia_chi_giao_hang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tình trạng đơn hàng</label>
                <select class="form-select" name="tinhtrangdonhang_id">
                    @foreach($tinhtrang as $tt)
                        <option value="{{ $tt->id }}" {{ ($donhang->tinhtrangdonhang_id == $tt->id) ? 'selected' : '' }}>
                            {{ $tt->ten_trang_thai }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="{{ route('admin.donhang') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>
@endsection
