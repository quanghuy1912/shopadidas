@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Thêm danh mục</div>
    <div class="card-body">
        <form action="{{ route('admin.danhmuc.them') }}" method="post" enctype="multipart/form-data">
            @csrf
            @include('admin.danhmuc._form')
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Lưu vào CSDL
            </button>
        </form>
    </div>
</div>
@endsection
