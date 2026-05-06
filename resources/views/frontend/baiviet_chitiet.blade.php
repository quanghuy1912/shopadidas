@extends('layouts.frontend')

@section('title', $baiviet->tieude)

@section('content')
    <style>
        .blog__details__quote {
            background: #f9f9f9;
            padding: 30px;
            margin-bottom: 40px;
            position: relative;
            border-left: 4px solid #e53637;
            border-radius: 5px;
        }
        .blog__details__quote i {
            color: #e53637;
            font-size: 24px;
            position: absolute;
            top: 20px;
            left: 20px;
        }
        .blog__details__quote p {
            margin-left: 40px;
            font-style: italic;
            color: #333;
        }
        .blog__details__quote h6 {
            text-align: right;
            font-size: 13px;
            color: #888;
            margin-top: 15px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .blog__details__text img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 20px 0;
        }
        .blog__details__option {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            flex-wrap: wrap;
            margin-bottom: 45px;
            padding-top: 25px;
            border-top: 1px solid #ebebeb;
            border-bottom: 1px solid #ebebeb;
            padding-bottom: 25px;
            width: 100%;
        }
        .blog__tags_section a {
            display: inline-block;
            background: #f1f1f1;
            color: #666;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            margin-right: 5px;
            text-decoration: none;
        }
        .blog__share_section {
            text-align: center;
            margin-bottom: 50px;
            padding: 30px;
            background: #fafafa;
            border-radius: 8px;
        }
        .share_icons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        .share_icons a {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 46px;
            height: 46px;
            background: #fff;
            border: 1px solid #e1e1e1;
            border-radius: 50%;
            color: #111;
            font-size: 18px;
            transition: all 0.3s;
            text-decoration: none;
        }
        .share_icons a:hover {
            background: #e53637;
            border-color: #e53637;
            color: #fff;
        }
        @media only screen and (max-width: 576px) {
            .blog__details__option { flex-direction: column; align-items: flex-start !important; }
        }
    </style>

    <section class="blog-hero spad">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-9 text-center">
                    <div class="blog__hero__text">
                        <h2>{{ $baiviet->tieude }}</h2>
                        <ul>
                            <li>Bởi: {{ $baiviet->User->name ?? 'Quản trị viên' }}</li>
                            <li>{{ \Carbon\Carbon::parse($baiviet->created_at)->format('d/m/Y') }}</li>
                            <li><i class="fa fa-eye"></i> {{ $baiviet->luotxem }} lượt xem</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="blog-details spad">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-12">
                    <div class="blog__details__content">
                        @if(session('success'))
                            <div class="alert alert-success text-center mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        @php
                            $filePath = public_path("upload/baiviet/anh-baiviet-$baiviet->id.jpg");
                            $anh = file_exists($filePath)
                                    ? asset("public/upload/baiviet/anh-baiviet-$baiviet->id.jpg")
                                    : asset('public/img/noimage.png');
                        @endphp
                        <div class="mb-4">
                            <img src="{{ $anh }}" alt="{{ $baiviet->tieude }}" style="width: 100%; border-radius: 8px;">
                        </div>

                        <div class="blog__details__quote">
                            <i class="fa fa-quote-left"></i>
                            <p>{{ $baiviet->tomtat }}</p>
                            <h6>_ {{ $baiviet->User->name ?? 'Quản trị viên' }} _</h6>
                        </div>

                        <div class="blog__details__text">
                            {!! $baiviet->noidung !!}
                        </div>

                        <div class="blog__details__option">
                            <div class="blog__tags_section">
                                <span>Chủ đề:</span>
                                <a href="{{ route('frontend.baiviet.chude', ['tenchude_slug' => $baiviet->ChuDe->tenchude_slug]) }}">
                                    #{{ $baiviet->ChuDe->tenchude }}
                                </a>
                            </div>
                        </div>

                        <div class="blog__share_section">
                            <h4 style="font-weight: 700; text-transform: uppercase; margin-bottom: 20px;">Chia sẻ bài viết này</h4>
                            <div class="share_icons">
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-envelope"></i></a>
                            </div>
                        </div>

                        <div class="blog__details__comment">
                            <h4 style="font-weight: 700; text-transform: uppercase; margin-bottom: 30px;">
                                {{ $baiviet->BinhLuanBaiViet->count() }} Bình luận
                            </h4>
                            @foreach($baiviet->BinhLuanBaiViet as $value)
                                <div class="blog__details__comment__item d-flex mb-4">
                                    <div class="blog__details__comment__item__pic me-3">
                                        <img src="{{ asset('public/img/blog/details/comment-1.png') }}"
                                             onerror="this.src='{{ asset('public/img/noimage.png') }}'"
                                             alt="" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                    </div>
                                    <div class="blog__details__comment__item__text p-3 bg-light rounded w-100">
                                        <h6 class="fw-bold mb-1">{{ $value->User->name }}</h6>
                                        <span class="text-muted small d-block mb-2">{{ \Carbon\Carbon::parse($value->created_at)->format('d/m/Y H:i') }}</span>
                                        <p class="mb-0">{{ $value->noidungbinhluan }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="blog__details__comment__form mt-5">
                            <h4 class="fw-bold mb-4">Để lại bình luận</h4>
                            <form action="{{ route('frontend.baiviet.binhluan') }}" method="post">
                                @csrf
                                <input type="hidden" name="baiviet_id" value="{{ $baiviet->id }}" />
                                <textarea name="noidungbinhluan" class="form-control mb-3 p-3" placeholder="Chia sẻ ý kiến của bạn..." style="height: 120px; resize: none; border: 1px solid #e1e1e1;" required></textarea>
                                @guest
                                    <p class="text-danger">Vui lòng <a href="{{ route('login') }}" class="fw-bold text-dark">đăng nhập</a> để bình luận.</p>
                                @else
                                    <button type="submit" class="site-btn" style="background: #111; color: #fff; border: none; padding: 12px 30px; font-weight: 700; text-transform: uppercase;">
                                        Gửi bình luận
                                    </button>
                                @endguest
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="related-blog spad mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title related-blog-title text-center mb-5">
                        <span>Tin tức liên quan</span>
                        <h2>Bài viết cùng chủ đề</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($baivietcungchuyemuc as $value)
                    @php
                        $filePath = public_path("upload/baiviet/anh-baiviet-$value->id.jpg");
                        $anh = file_exists($filePath)
                                ? asset("public/upload/baiviet/anh-baiviet-$value->id.jpg")
                                : asset('public/img/noimage.png');
                    @endphp

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="blog__item">
                            <div class="blog__item__pic" style="background-image: url('{{ $anh }}'); height: 240px; border-radius: 5px;"></div>
                            <div class="blog__item__text pt-3">
                                <span class="text-muted small"><img src="{{ asset('public/img/icon/calendar.png') }}" alt=""> {{ \Carbon\Carbon::parse($value->created_at)->format('d/m/Y') }}</span>
                                <h5 class="mt-2 mb-2"><a href="{{ route('frontend.baiviet.chitiet', ['tenchude_slug' => $value->ChuDe->tenchude_slug, 'tieude_slug' => $value->tieude_slug . '-' . $value->id . '.html']) }}" class="text-dark text-decoration-none fw-bold">{{ $value->tieude }}</a></h5>
                                <a href="{{ route('frontend.baiviet.chitiet', ['tenchude_slug' => $value->ChuDe->tenchude_slug, 'tieude_slug' => $value->tieude_slug . '-' . $value->id . '.html']) }}" class="text-uppercase fw-bold text-dark border-bottom border-danger text-decoration-none">Đọc tiếp</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection