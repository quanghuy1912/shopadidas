@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Cập nhật danh mục</div>
    <div class="card-body">
        <form action="{{ route('admin.danhmuc.sua', ['id' => $danhmuc->id]) }}" method="post" enctype="multipart/form-data">
            @csrf
            @include('admin.danhmuc._form')
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Cập nhật
            </button>
        </form>
    </div>
</div>
@endsection
