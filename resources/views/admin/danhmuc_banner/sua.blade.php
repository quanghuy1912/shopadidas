@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Cap nhat banner danh muc</div>
    <div class="card-body">
        <form action="{{ route('admin.danhmuc-banner.sua', ['id' => $banner->id]) }}" method="post" enctype="multipart/form-data">
            @csrf
            @include('admin.danhmuc_banner._form')
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Cap nhat
            </button>
        </form>
    </div>
</div>
@endsection