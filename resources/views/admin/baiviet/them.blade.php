@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-primary fw-bold">
            <i class="fa-solid fa-pen-to-square me-2"></i> Thêm bài viết mới
        </h5>
        <a href="{{ route('admin.baiviet') }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.baiviet.them') }}" method="post" class="needs-validation" novalidate>
            @csrf
            
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="chude_id">Chủ đề <span class="text-danger">*</span></label>
                        <select class="form-select @error('chude_id') is-invalid @enderror" id="chude_id" name="chude_id" required>
                            <option value="">-- Chọn chủ đề --</option>
                            @foreach($chude as $value)
                                <option value="{{ $value->id }}" {{ old('chude_id') == $value->id ? 'selected' : '' }}>
                                    {{ $value->tenchude }}
                                </option>
                            @endforeach
                        </select>
                        @error('chude_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" for="tieude">Tiêu đề bài viết <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('tieude') is-invalid @enderror" id="tieude" name="tieude" value="{{ old('tieude') }}" required />
                        @error('tieude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" for="tomtat">Tóm tắt ngắn</label>
                        <textarea class="form-control @error('tomtat') is-invalid @enderror" id="tomtat" name="tomtat" rows="5">{{ old('tomtat') }}</textarea>
                        @error('tomtat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="noidung">Nội dung chi tiết <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('noidung') is-invalid @enderror" id="noidung" name="noidung">{{ old('noidung') }}</textarea>
                        @error('noidung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-save me-1"></i> Lưu bài viết
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('javascript')
{{-- T�ch h?p CKEditor 5 t? CDN --}}
<script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#noidung'), {
            // C?u h�nh toolbar t�y ch?n n?u c?n
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote' ],
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endsection