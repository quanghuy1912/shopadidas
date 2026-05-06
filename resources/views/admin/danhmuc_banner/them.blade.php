@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Them banner danh muc</div>
    <div class="card-body">
        <form action="{{ route('admin.danhmuc-banner.them') }}" method="post" enctype="multipart/form-data">
            @csrf
            @include('admin.danhmuc_banner._form')
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Luu vao CSDL
            </button>
        </form>
    </div>
</div>
@endsection