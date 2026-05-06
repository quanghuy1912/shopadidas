@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-warning fw-bold">
            <i class="fa-solid fa-pen-to-square me-2"></i> Sửa Bình luận
        </h5>
        <a href="{{ route('admin.binhluanbaiviet') }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.binhluanbaiviet.sua', ['id' => $binhluanbaiviet->id]) }}" method="post" class="needs-validation" novalidate>
            @csrf

            <div class="alert alert-info mb-3">
                <i class="fa-solid fa-user me-2"></i> Người đăng: <strong>{{ $binhluanbaiviet->NguoiDung->name }}</strong>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold" for="baiviet_id">Bài viết <span class="text-danger">*</span></label>
                <select class="form-select @error('baiviet_id') is-invalid @enderror" id="baiviet_id" name="baiviet_id" required>
                    <option value="">-- Chọn bài viết --</option>
                    @foreach($baiviet as $value)
                        <option value="{{ $value->id }}"
                            {{ (old('baiviet_id', $binhluanbaiviet->baiviet_id) == $value->id) ? 'selected' : '' }}>
                            {{ $value->tieude }}
                        </option>
                    @endforeach
                </select>
                @error('baiviet_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold" for="noidungbinhluan">Nội dung bình luận <span class="text-danger">*</span></label>
                <textarea class="form-control @error('noidungbinhluan') is-invalid @enderror"
                          id="noidungbinhluan"
                          name="noidungbinhluan"
                          rows="4"
                          required>{{ old('noidungbinhluan', $binhluanbaiviet->noidungbinhluan) }}</textarea>
                @error('noidungbinhluan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-warning text-dark px-4">
                    <i class="fa-solid fa-save me-1"></i> Cập nhật
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
