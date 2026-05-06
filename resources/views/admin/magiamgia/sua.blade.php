@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Sửa Mã giảm giá</div>
    <div class="card-body">
        <form action="{{ route('admin.magiamgia.sua', $magiamgia->id) }}" method="post">
            @csrf

            <!-- Mã code: để disabled hoặc readonly để người dùng biết không sửa được -->
            <div class="mb-3">
                <label>Mã Code (Không được sửa)</label>
                <input type="text" class="form-control" value="{{ $magiamgia->ma_code }}" disabled>
                <!-- Không cần name="ma_code" ở đây vì ta không gửi lên server -->
            </div>

            <!-- Giá trị giảm: name phải là 'gia_tri_giam' -->
            <div class="mb-3">
                <label>Giá trị giảm</label>
                <input type="number" class="form-control" name="gia_tri_giam" value="{{ $magiamgia->gia_tri_giam }}" required>
            </div>

            <!-- Số lượng: name phải là 'so_luong_cho_phep' -->
            <div class="mb-3">
                <label>Số lượng cho phép</label>
                <input type="number" class="form-control" name="so_luong_cho_phep" value="{{ $magiamgia->so_luong_cho_phep }}">
            </div>

            <!-- Ngày hết hạn: name phải là 'ngay_ket_thuc' -->
            <div class="mb-3">
                <label>Ngày hết hạn</label>
                <input type="date" class="form-control" name="ngay_ket_thuc" value="{{ $magiamgia->ngay_ket_thuc }}">
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
    </div>
</div>
@endsection
