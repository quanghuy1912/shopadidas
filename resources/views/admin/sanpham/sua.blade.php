@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header"><i class="fa-solid fa-edit"></i> Cap nhat San pham: {{ $sanpham->ten_san_pham }}</div>
    <div class="card-body">
        <form action="{{ route('admin.sanpham.sua', ['id' => $sanpham->id]) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Danh muc <span class="text-danger">*</span></label>
                    <select class="form-select @error('danhmuc_id') is-invalid @enderror" name="danhmuc_id" required>
                        <option value="">-- Chon danh muc --</option>
                        @foreach($danhmuc as $dm)
                            <option value="{{ $dm->id }}" {{ (old('danhmuc_id', $sanpham->danhmuc_id) == $dm->id) ? 'selected' : '' }}>
                                {{ $dm->ten_danhmuc }}
                            </option>
                        @endforeach
                    </select>
                    @error('danhmuc_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Hang san xuat <span class="text-danger">*</span></label>
                    <select class="form-select @error('hangsanxuat_id') is-invalid @enderror" name="hangsanxuat_id" required>
                        <option value="">-- Chon hang --</option>
                        @foreach($hangsanxuat as $hang)
                            <option value="{{ $hang->id }}" {{ (old('hangsanxuat_id', $sanpham->hangsanxuat_id) == $hang->id) ? 'selected' : '' }}>
                                {{ $hang->ten_hang }}
                            </option>
                        @endforeach
                    </select>
                    @error('hangsanxuat_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Doi tuong <span class="text-danger">*</span></label>
                    <select class="form-select @error('doi_tuong') is-invalid @enderror" name="doi_tuong" required>
                        <option value="nam" {{ old('doi_tuong', $sanpham->doi_tuong) == 'nam' ? 'selected' : '' }}>Nam</option>
                        <option value="nu" {{ old('doi_tuong', $sanpham->doi_tuong) == 'nu' ? 'selected' : '' }}>Nu</option>
                        <option value="tre-em" {{ old('doi_tuong', $sanpham->doi_tuong) == 'tre-em' ? 'selected' : '' }}>Tre em</option>
                        <option value="unisex" {{ old('doi_tuong', $sanpham->doi_tuong ?? 'unisex') == 'unisex' ? 'selected' : '' }}>Unisex</option>
                    </select>
                    @error('doi_tuong') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Ten san pham <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('ten_san_pham') is-invalid @enderror" name="ten_san_pham" value="{{ old('ten_san_pham', $sanpham->ten_san_pham) }}" required>
                    @error('ten_san_pham') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Don gia (VND) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('don_gia') is-invalid @enderror" name="don_gia" value="{{ old('don_gia', $sanpham->don_gia) }}" required min="0">
                    @error('don_gia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Hinh anh san pham</label>

                    @if(!empty($sanpham->hinh_anh))
                        <div class="mb-2">
                            @php
                                $editImageSrc = str_starts_with($sanpham->hinh_anh, 'uploads/') ? asset('public/storage/' . $sanpham->hinh_anh) :
                                                (str_starts_with($sanpham->hinh_anh, 'img/') ? asset('public/' . $sanpham->hinh_anh) :
                                                (str_starts_with($sanpham->hinh_anh, 'public/img/') ? asset($sanpham->hinh_anh) : ''));
                            @endphp
                            <img src="{{ $editImageSrc }}" width="150" class="img-thumbnail" />
                            <span class="d-block small text-danger mt-1">Bo trong o ben duoi neu muon giu nguyen anh cu.</span>
                        </div>
                    @endif

                    <input type="file" class="form-control @error('hinhanh') is-invalid @enderror" name="hinhanh">
                    @error('hinhanh') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Mo ta chi tiet</label>
                    <textarea class="form-control" name="motasanpham" rows="3">{{ old('motasanpham', $sanpham->mo_ta) }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Cap nhat San pham</button>
        </form>
    </div>
</div>
@endsection
