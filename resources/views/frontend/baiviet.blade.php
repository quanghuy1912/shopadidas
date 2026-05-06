@extends('layouts.frontend')

@section('title', $title)

@section('content')
    <section class="breadcrumb-blog set-bg" style="background-image: url('{{ asset('public/img/breadcrumb-bg.jpg') }}');">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>{{ $title }}</h2>
                </div>
            </div>
        </div>
    </section>

    <section class="blog spad">
        <div class="container">
            <div class="row">
                @forelse($baiviet as $value)
                    @php
                        $filePath = public_path("upload/baiviet/anh-baiviet-$value->id.jpg");
                        $anh = file_exists($filePath)
                                ? asset("public/upload/baiviet/anh-baiviet-$value->id.jpg")
                                : asset('public/img/noimage.png');
                    @endphp

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="blog__item">
                            <div class="blog__item__pic" style="background-image: url('{{ $anh }}'); background-size: cover; background-position: center; height: 250px;"></div>

                            <div class="blog__item__text">
                                <span>
                                    <img src="{{ asset('public/img/icon/calendar.png') }}" alt="">
                                    {{ \Carbon\Carbon::parse($value->created_at)->format('d/m/Y') }}
                                </span>

                                <h5>
                                    <a href="{{ route('frontend.baiviet.chitiet', [
                                        'tenchude_slug' => $value->ChuDe->tenchude_slug,
                                        'tieude_slug' => $value->tieude_slug . '-' . $value->id . '.html'
                                    ]) }}">
                                        {{ $value->tieude }}
                                    </a>
                                </h5>

                                <a href="{{ route('frontend.baiviet.chitiet', [
                                    'tenchude_slug' => $value->ChuDe->tenchude_slug,
                                    'tieude_slug' => $value->tieude_slug . '-' . $value->id . '.html'
                                ]) }}">
                                    Đọc tiếp
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>ChÆ°a cÃ³ bÃ i viáº¿t nÃ o Ä‘á»ƒ hiá»ƒn thá»‹.</p>
                    </div>
                @endforelse
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="product__pagination">
                        {{ $baiviet->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
