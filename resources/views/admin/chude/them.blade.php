@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-primary fw-bold">
            <i class="fa-solid fa-plus-circle me-2"></i> Th�m Ch? d? m?i
        </h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.chude.them') }}" method="post" class="needs-validation" novalidate>
            @csrf
            
            <div class="mb-3">
                <label class="form-label fw-bold" for="tenchude">T�n ch? d? <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('tenchude') is-invalid @enderror" 
                       id="tenchude" 
                       name="tenchude" 
                       value="{{ old('tenchude') }}" 
                       placeholder="V� d?: Tin t?c c�ng ngh?, Khuy?n m�i..."
                       required />
                
                @error('tenchude')
                    <div class="invalid-feedback">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save me-1"></i> Luu l?i
                </button>
                <a href="{{ route('admin.chude') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left me-1"></i> Quay l?i
                </a>
            </div>
        </form>
    </div>
</div>
@endsection