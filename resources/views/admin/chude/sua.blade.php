@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-warning fw-bold">
            <i class="fa-solid fa-pen-to-square me-2"></i> Cập nhật Chủ đề
        </h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.chude.sua', ['id' => $chude->id]) }}" method="post" class="needs-validation" novalidate>
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold" for="tenchude">Tên chủ đề <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('tenchude') is-invalid @enderror"
                       id="tenchude"
                       name="tenchude"
                       value="{{ old('tenchude', $chude->tenchude) }}"
                       required />

                @error('tenchude')
                    <div class="invalid-feedback">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning text-dark">
                    <i class="fa-solid fa-save me-1"></i> Cập nhật
                </button>
                <a href="{{ route('admin.chude') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
