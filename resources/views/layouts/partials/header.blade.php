@php
$giayRoot = $headerMenuRoots->get('giay');
$namRoot = $headerMenuRoots->get('nam');
$nuRoot = $headerMenuRoots->get('nu');
$treEmRoot = $headerMenuRoots->get('tre-em');
$theThaoRoot = $headerMenuRoots->get('the-thao');
$outletRoot = $headerMenuRoots->get('outlet');

$collectionGroups = [
'giay' => $headerCollections->get('giay', collect())->keyBy('slug'),
'nam' => $headerCollections->get('nam', collect())->keyBy('slug'),
'nu' => $headerCollections->get('nu', collect())->keyBy('slug'),
'tre-em' => $headerCollections->get('tre-em', collect())->keyBy('slug'),
];
$brandCollections = ($headerBrandCollections ?? collect())->keyBy('slug');
$articleTopics = $headerArticleTopics ?? collect();
$featuredArticles = $headerFeaturedArticles ?? collect();

$menuImages = [
'giay' => [
'Samba' => 'public/img/banner/bannermenu/banner-giay-1.jpg',
'Gazelle' => 'public/img/banner/bannermenu/banner-giay-2.jpg',
'Campus' => 'public/img/banner/bannermenu/banner-giay-3.jpg',
'Spezial' => 'public/img/banner/bannermenu/banner-giay-4.jpg',
'Superstar' => 'public/img/banner/bannermenu/banner-giay-5.jpg',
],
'menu_promos' => [
'nam' => [
'thumbs' => [
['src' => 'public/img/banner/bannermenu/banner-menu-1.jpg', 'text_link' => null],
],
'side_small' => 'public/img/banner/bannermenu/banner-menu-3.jpg',
'side_card' => 'public/img/banner/bannermenu/banner-menu-2.jpg',
],
'nu' => [
'thumbs' => [
['src' => 'public/img/banner/bannermenu/banner-menu-1.jpg', 'text_link' => null],
['src' => 'public/img/banner/bannermenu/banner-menu-4.jpg', 'text_link' => 'Chấm bi'],
],
'side_small' => 'public/img/banner/bannermenu/banner-menu-3.jpg',
'side_card' => 'public/img/banner/bannermenu/banner-menu-2.jpg',
],
'tre-em' => [
'thumbs' => [],
'side_small' => 'public/img/banner/bannermenu/banner-menu-5.jpg',
'side_card' => 'public/img/banner/bannermenu/banner-menu-6.jpg',
],
],
'brands' => [
'originals' => 'public/img/banner/bannermenu/banner-menu-14.jpg',
'adidas-thuong-ngay' => 'public/img/banner/bannermenu/banner-menu-15.jpg',
'terrex' => 'public/img/banner/bannermenu/banner-menu-16.jpg',
'du-an-hop-tac' => 'public/img/banner/bannermenu/banner-menu-17.jpg',
],
];

$labelMap = [
'giay' => 'GIÀY',
'nam' => 'NAM',
'nu' => 'NỮ',
'tre-em' => 'TRẺ EM',
'the-thao' => 'THỂ THAO',
'outlet' => 'OUTLET',
'nam-noi-bat' => 'NỔI BẬT',
'nam-duoc-yeu-thich-trong-thang' => 'ĐƯỢC YÊU THÍCH TRONG THÁNG',
'nam-sale' => 'SALE',
'nu-noi-bat' => 'NỔI BẬT',
'nu-duoc-yeu-thich-trong-thang' => 'ĐƯỢC YÊU THÍCH TRONG THÁNG',
'nu-sale' => 'SALE',
'tre-em-noi-bat' => 'NỔI BẬT',
'tre-em-duoc-yeu-thich-trong-thang' => 'ĐƯỢC YÊU THÍCH TRONG THÁNG',
'shop-the-teens-range' => 'SHOP THE TEENS RANGE',
'nam-giay' => 'GIÀY',
'nam-quan-ao' => 'QUẦN ÁO',
'nam-phu-kien' => 'PHỤ KIỆN',
'nam-the-thao' => 'THỂ THAO',

    'nu-giay' => 'GIÀY',
    'nu-quan-ao' => 'QUẦN ÁO',
    'nu-phu-kien' => 'PHỤ KIỆN',
    'nu-the-thao' => 'THỂ THAO',

    'thanh-thieu-nien-8-16' => 'THANH THIẾU NIÊN (8-16)',
    'tre-em-4-8' => 'TRẺ EM (4-8)',
    'tre-nho-tre-moi-biet-di-1-4' => 'TRẺ NHỎ & TRẺ MỚI BIẾT ĐI (1-4)',

    'the-thao-tre-em' => 'THỂ THAO',
    'giay-hang-moi-ve' => 'GIÀY HÀNG MỚI VỀ',
    'trending-shoes' => 'TRENDING SHOES',
    'dong-giay-bieu-tuong' => 'DÒNG GIÀY BIỂU TƯỢNG',
    'originals' => 'ORIGINALS',
    'adidas-thuong-ngay' => 'ADIDAS SPORTSWEAR',
    'terrex' => 'TERREX',
    'du-an-hop-tac' => 'DỰ ÁN HỢP TÁC',
];

$display = fn ($slug, $fallback) => $labelMap[$slug] ?? $fallback;
$categoryDisplayMap = [
    'the-thao-bong-da' => 'Bóng đá',
    'the-thao-chay-bo' => 'Chạy',
    'the-thao-tap-luyen' => 'Tập luyện',
    'the-thao-bong-ro' => 'Bóng rổ',
    'the-thao-quan-vot' => 'Quần vợt',
    'the-thao-boi-loi' => 'Bơi lội',
    'the-thao-danh-gon' => 'Đánh gôn',
    'nam-giay-bong-da' => 'Bóng đá',
    'nam-giay-chay-bo' => 'Chạy bộ',
    'nam-giay-tap-luyen' => 'Tập luyện',
    'nam-giay-ngoai-troi' => 'Ngoài trời',
    'nam-giay-bong-ro' => 'Bóng rổ',
    'nam-giay-dep-xo-ngon' => 'Dép & Dép xỏ ngón',
    'nam-giay-quan-vot' => 'Quần vợt',
    'nam-ao-thun-ao-polo-quan-ao' => 'Áo thun & Áo polo',
    'nam-ao-jersey-quan-ao' => 'Ao Jersey',
    'nam-ao-hoodie-quan-ao' => 'Áo hoodie',
    'nam-bo-do-the-thao-quan-ao' => 'Bộ đồ thể thao',
    'nam-quan-bo-quan-ao' => 'Quần bó',
    'nam-ao-khoac-quan-ao' => 'Áo khoác',
    'nam-phu-kien-tat-ca-tui' => 'Tất cả túi',
    'nam-phu-kien-mu-luoi-trai-doi-dau' => 'Mũ lưỡi trai & Đội đầu',
    'nam-phu-kien-gang-tay' => 'Găng tay',
    'nam-phu-kien-bao-ve-ong-chan-bang-buoc' => 'Ốp bảo vệ ống chân & Băng buộc',
    'nu-giay-chay-bo' => 'Chạy bộ',
    'nu-giay-tap-luyen' => 'Tập luyện',
    'nu-giay-dep-xo-ngon' => 'Dép & Dép xỏ ngón',
    'nu-giay-quan-vot' => 'Quần vợt',
    'nu-giay-sneakers' => 'Giày sneaker đen',
    'nu-giay-bong-da' => 'Bóng đá',
    'nu-giay-ngoai-troi' => 'Ngoài trời',
    'nu-giay-bong-ro' => 'Bóng rổ',
    'nu-ao-thun-croptop-quan-ao' => 'Áo thun & croptop',
    'nu-ao-ni-quan-ao' => 'Áo nỉ',
    'nu-ao-nguc-the-thao-quan-ao' => 'Áo ngực thể thao',
    'nu-ao-jersey-quan-ao' => 'Ao Jersey',
    'nu-ao-hoodie-quan-ao' => 'Áo hoodie',
    'nu-ao-khoac-quan-ao' => 'Áo khoác',
    'nu-quan-short-quan-ao' => 'Quần short',
    'nu-dam-quan-ao' => 'Đầm',
    'nu-chan-vay-quan-ao' => 'Chân váy',
    'nu-co-ban-quan-ao' => 'Cơ bản',
];
$itemLabelMap = [
    'Dam' => 'Đầm',
    'Ao ni' => 'Áo nỉ',
    'Ao hoodie' => 'Áo hoodie',
    'Ao jersey' => 'Ao Jersey',
    'Ao khoac' => 'Áo khoác',
    'Ao nguc the thao' => 'Áo ngực thể thao',
    'Ao thun & croptop' => 'Áo thun & croptop',
    'Dep & Dep xo ngon' => 'Dép & Dép xỏ ngón',
    'Mu luoi trai & Doi dau' => 'Mũ lưỡi trai & Đội đầu',
    'Tat ca tui' => 'Tất cả túi',
    'Tat' => 'Tất',
    'Gang tay' => 'Găng tay',
    'Quan ao' => 'Quần áo',
    'Phu kien' => 'Phụ kiện',
    'Quan bo' => 'Quần bó',
    'Quan short' => 'Quần short',
    'Chan vay' => 'Chân váy',
    'Co ban' => 'Cơ bản',
    'Ngoai troi' => 'Ngoài trời',
    'Bong da' => 'Bóng đá',
    'Bong ro' => 'Bóng rổ',
    'Chay bo' => 'Chạy bộ',
    'Chay' => 'Chạy',
    'Tap luyen' => 'Tập luyện',
    'Tap yoga' => 'Tập yoga',
    'Danh gon' => 'Đánh gôn',
    'Quan vot' => 'Quần vợt',
    'Cau long' => 'Cầu lông',
    'Tren san' => 'Trên sân',
    'Giay sneaker den' => 'Giày sneaker đen',
    'Hang moi ve' => 'Hàng mới về',
    'Doc quyen hoi vien' => 'Độc quyền hội viên',
    'Quan ao be trai' => 'Quần áo bé trai',
    'Quan ao be gai' => 'Quần áo bé gái',
    'Giay be trai' => 'Giày bé trai',
    'Giay be gai' => 'Giày bé gái',
    'New arrivals' => 'New Arrivals',
];
$itemSlugLabelMap = [
'nam-noi-bat-hang-moi-ve' => 'Hàng mới về',
'nam-noi-bat-doc-quyen-hoi-vien' => 'Độc quyền hội viên',
'nu-noi-bat-hang-moi-ve' => 'Hàng mới về',
'nu-noi-bat-doc-quyen-hoi-vien' => 'Độc quyền hội viên',
'trending-shoes-tiep-suc-duong-chay' => 'Tiếp sức đường chạy',
'trending-shoes-giay-di-bo' => 'Giày đi bộ',
'nu-yeu-thich-ba-le' => 'Ba lê',
'tre-em-noi-bat-moi-cho-tre-em' => 'Mới cho trẻ em',
'nam-sale-quan-ao' => 'Quần áo',
'nu-sale-quan-ao' => 'Quần áo',
'nam-sale-phu-kien' => 'Phụ kiện',
'nu-sale-phu-kien' => 'Phụ kiện',
];
$displayCategory = fn ($category) => $categoryDisplayMap[$category->slug] ?? $display($category->slug, $category->ten_danhmuc);
$displayItem = fn ($text) => $itemLabelMap[$text] ?? $text;
$displayMenuItem = fn ($item) => $itemSlugLabelMap[$item->slug] ?? $displayItem($item->ten_muc);
$menuLinkClass = fn ($text) => mb_strlen(trim($text)) >= 16 ? 'is-long-label' : '';

$orderedChildren = function ($root, array $slugs) {
return collect($slugs)
->map(fn ($slug) => $root?->children->firstWhere('slug', $slug))
->filter();
};

$menuStructures = [
'nam' => [
'root' => $namRoot,
'collections' => [
'featured' => $collectionGroups['nam']->get('nam-noi-bat'),
'secondary' => $collectionGroups['nam']->get('nam-duoc-yeu-thich-trong-thang'),
'sale' => $collectionGroups['nam']->get('nam-sale'),
],
'children' => $orderedChildren($namRoot, ['nam-giay', 'nam-quan-ao', 'nam-phu-kien', 'nam-the-thao']),
'footer' => [
"Tất cả sản phẩm dành cho nam",
"Tất cả giày nam",
"Tất cả quần áo nam",
"Tất cả phụ kiện dành cho nam",
"All Men's Sports",
],
],
'nu' => [
'root' => $nuRoot,
'collections' => [
'featured' => $collectionGroups['nu']->get('nu-noi-bat'),
'secondary' => $collectionGroups['nu']->get('nu-duoc-yeu-thich-trong-thang'),
'sale' => $collectionGroups['nu']->get('nu-sale'),
],
'children' => $orderedChildren($nuRoot, ['nu-giay', 'nu-quan-ao', 'nu-phu-kien', 'nu-the-thao']),
'footer' => [
'Tất cả sản phẩm dành cho nữ',
'Tất cả giày nữ',
'Tất cả quần áo nữ',
'Tất cả phụ kiện dành cho nữ',
'Tất cả đồ thể thao dành cho nữ',
],
],
'tre-em' => [
'root' => $treEmRoot,
'collections' => [
'featured' => $collectionGroups['tre-em']->get('tre-em-noi-bat'),
'secondary' => $collectionGroups['tre-em']->get('tre-em-duoc-yeu-thich-trong-thang'),
'sale' => $collectionGroups['tre-em']->get('shop-the-teens-range'),
],
'children' => $orderedChildren($treEmRoot, ['thanh-thieu-nien-8-16', 'tre-em-4-8', 'tre-nho-tre-moi-biet-di-1-4', 'the-thao-tre-em']),
'footer' => [
'Tất cả sản phẩm trẻ em',
'Tất cả sản phẩm thanh thiếu niên (8 - 16)',
'Tất cả sản phẩm trẻ em (4 - 8)',
'Tất cả sản phẩm trẻ nhỏ (1 - 4)',
],
],
];
@endphp

<header class="header">
    <div class="header__top">
        <div class="container-fluid">
            <div class="header__top__left text-center">
                <p>TRẢ HÀNG DỄ DÀNG <span></span></p>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="container-custom">
            <div class="header__utility-row">
                <div class="header__top__links header__utility-links">
                    <a href="{{ route('frontend.lienhe') }}">tìm cửa hàng</a>
                    <a href="javascript:void(0)">trợ giúp</a>
                    <a href="javascript:void(0)">danh sách sản phẩm yêu thích</a>
                    <a href="{{ route('user.donhang') }}">theo dõi đơn hàng</a>
                    <div class="lang-wrapper lang-wrapper--top">
                        <div class="lang-toggle">
                            <img src="https://flagcdn.com/w40/vn.png" alt="VN">
                        </div>
                        <div class="lang-dropdown">
                            <p>Chọn ngôn ngữ</p>
                            <label>
                                <input type="radio" name="lang" value="vi" checked>
                                Tiếng Việt
                            </label>
                            <label>
                                <input type="radio" name="lang" value="en">
                                English
                            </label>
                            <button class="btn-save">Lưu -></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row align-items-center header__main-row">
                <div class="col-lg-4 col-md-3 header__main-col header__main-col--logo">
                    <div class="header__logo">
                        <a href="{{ route('frontend.home') }}">
                            <img src="{{ asset('public/img/logo-adidas.png') }}" alt="Adidas Logo">
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 header__main-col header__main-col--menu">
                    <nav class="header__menu mobile-menu">
                        <ul class="header__menu__nav">
                            @if($giayRoot)
                            @php
                            $giayNew = $collectionGroups['giay']->get('giay-hang-moi-ve');
                            $giayTrending = $collectionGroups['giay']->get('trending-shoes');
                            $giayIcons = $collectionGroups['giay']->get('dong-giay-bieu-tuong')?->mucs ?? collect();
                            @endphp
                            <li class="has-mega has-mega--shoes">
                                <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $giayRoot->slug]) }}">{{ $display($giayRoot->slug, mb_strtoupper($giayRoot->ten_danhmuc)) }}</a>
                                <div class="mega-menu-panel mega-menu-panel--shoes">
                                    <div class="mega-menu-panel__inner">
                                        <div class="mega-menu-shoes">
                                            <div class="mega-menu-shoes__sidebar">
                                                @foreach([$giayNew, $giayTrending] as $collection)
                                                @if($collection)
                                                <div class="mega-menu-column">
                                                    <h4>{{ $display($collection->slug, mb_strtoupper($collection->ten_bo_suu_tap)) }}</h4>
                                                    @foreach($collection->mucs as $item)
                                                    <a href="{{ route('frontend.sanpham') }}" class="{{ $menuLinkClass($displayMenuItem($item)) }}">{{ $displayMenuItem($item) }}</a>
                                                    @endforeach
                                                </div>
                                                @endif
                                                @endforeach
                                            </div>

                                            <div class="mega-menu-shoes__content">
                                                @foreach($giayIcons as $item)
                                                <a href="{{ route('frontend.sanpham') }}" class="mega-menu-shoe-card">
                                                    <h4>{{ $item->ten_muc }}</h4>
                                                    <div class="mega-menu-shoe-card__image">
                                                        <img src="{{ asset($menuImages['giay'][$item->ten_muc] ?? 'public/img/banner/bannermenu/banner-giay-1.jpg') }}" alt="{{ $item->ten_muc }}">
                                                    </div>
                                                </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @endif

                            @foreach($menuStructures as $menuKey => $config)
                            @php
                            $root = $config['root'] ?? null;
                            $featured = $config['collections']['featured'] ?? null;
                            $secondary = $config['collections']['secondary'] ?? null;
                            $sale = $config['collections']['sale'] ?? null;
                            $children = $config['children'] ?? [];
                            $footerItems = $config['footer'] ?? [];
                            $promoConfig = $menuImages['menu_promos'][$menuKey] ?? ['thumbs' => [], 'side_small' => null, 'side_card' => null];
                            @endphp
                            @if($root)
                            <li class="has-mega">
                                <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $root->slug]) }}">{{ $display($root->slug, mb_strtoupper($root->ten_danhmuc)) }}</a>
                                <div class="mega-menu-panel">
                                    <div class="mega-menu-panel__inner">
                                        <div class="mega-menu-panel__grid">
                                            <div class="mega-menu-column">
                                                @if($featured)
                                                <h4>{{ $display($featured->slug, mb_strtoupper($featured->ten_bo_suu_tap)) }}</h4>
                                                @foreach($featured->mucs as $item)
                                                <a href="{{ route('frontend.sanpham') }}" class="{{ $menuLinkClass($displayMenuItem($item)) }}">{{ $displayMenuItem($item) }}</a>
                                                @endforeach
                                                @endif

                                                @if($secondary)
                                                <h4 class="mega-menu-column__title-spacer">{{ $display($secondary->slug, mb_strtoupper($secondary->ten_bo_suu_tap)) }}</h4>
                                                @foreach($secondary->mucs as $item)
                                                <a href="{{ route('frontend.sanpham') }}" class="{{ $menuLinkClass($displayMenuItem($item)) }}">{{ $displayMenuItem($item) }}</a>
                                                @endforeach
                                                @endif

                                                @if(!empty($promoConfig['thumbs']))
                                                <div class="mega-menu-thumb-stack">
                                                    @foreach($promoConfig['thumbs'] as $thumb)
                                                    @if(!empty($thumb['text_link']))
                                                    <a href="{{ route('frontend.sanpham') }}" class="mega-menu-thumb-text-link">{{ $thumb['text_link'] }}</a>
                                                    @endif
                                                    <a href="{{ route('frontend.sanpham') }}" class="mega-menu-thumb mega-menu-thumb--small">
                                                        <img src="{{ asset($thumb['src']) }}" alt="Mega menu thumb">
                                                    </a>
                                                    @endforeach
                                                </div>
                                                @endif
                                            </div>

                                            @foreach($children as $child)
                                            <div class="mega-menu-column">
                                                <h4>{{ $display($child->slug, mb_strtoupper($displayCategory($child))) }}</h4>
                                                @foreach($child->children->reject(fn ($grandChild) => $grandChild->slug === 'the-thao-bong-da') as $grandChild)
                                                <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $grandChild->slug]) }}" class="{{ $menuLinkClass($displayCategory($grandChild)) }}">{{ $displayItem($displayCategory($grandChild)) }}</a>
                                                @endforeach
                                            </div>
                                            @endforeach

                                            @if($sale)
                                            <div class="mega-menu-column">
                                                <h4>{{ $display($sale->slug, mb_strtoupper($sale->ten_bo_suu_tap)) }}</h4>
                                                @foreach($sale->mucs as $item)
                                                <a href="{{ route('frontend.sanpham') }}" class="{{ $menuLinkClass($displayMenuItem($item)) }}">{{ $displayMenuItem($item) }}</a>
                                                @endforeach
                                            </div>
                                            @endif

                                            <div class="mega-menu-promo">
                                                <h4>ADIDAS X AUDI REVOLUTION F1 TEAM</h4>
                                                <a href="{{ route('frontend.sanpham') }}" class="mega-menu-thumb">
                                                    <img src="{{ asset($promoConfig['side_small'] ?? 'public/img/banner/bannermenu/banner-menu-3.jpg') }}" alt="Adidas x Audi">
                                                </a>
                                                <div class="mega-menu-promo__card">
                                                    <img src="{{ asset($promoConfig['side_card'] ?? 'public/img/banner/bannermenu/banner-menu-2.jpg') }}" alt="FIFA World Cup away kits">
                                                    <div class="mega-menu-promo__content">
                                                        <h5>FIFA WORLD CUP 26 AWAY KITS</h5>
                                                        <p>Trang phục sân khách FIFA World Cup 26 biến các biểu tượng quốc gia thành phong cách mặc mỗi ngày.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mega-menu-footer">
                                            @foreach($footerItems as $footerItem)
                                            <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $root->slug]) }}">{{ $footerItem }}</a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @endif
                            @endforeach

                            @if($theThaoRoot)
                            <li><a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $theThaoRoot->slug]) }}">{{ $display($theThaoRoot->slug, mb_strtoupper($theThaoRoot->ten_danhmuc)) }}</a></li>
                            @endif

                            <li class="has-mega">
                                <a href="{{ route('frontend.baiviet') }}">CHỦ ĐỀ</a>
                                @if($articleTopics->isNotEmpty())
                                <div class="mega-menu-panel mega-menu-panel--brands">
                                    <div class="mega-menu-panel__inner">
                                        <div class="mega-menu-panel__grid mega-menu-panel__grid--brands">
                                            @foreach($articleTopics->take(4) as $topic)
                                            <div class="mega-menu-column mega-menu-column--brands">
                                                <h4>
                                                    <a href="{{ route('frontend.baiviet.chude', ['tenchude_slug' => $topic->tenchude_slug]) }}">
                                                        {{ mb_strtoupper($topic->tenchude) }}
                                                    </a>
                                                </h4>
                                                @foreach(($featuredArticles->get($topic->id) ?? collect())->take(3) as $article)
                                                <a href="{{ route('frontend.baiviet.chitiet', ['tenchude_slug' => $topic->tenchude_slug, 'tieude_slug' => $article->tieude_slug . '-' . $article->id . '.html']) }}" class="{{ $menuLinkClass($article->tieude) }}">
                                                    {{ $article->tieude }}
                                                </a>
                                                @endforeach
                                            </div>
                                            @endforeach
                                            <a href="{{ route('frontend.baiviet') }}">Tất cả bài viết</a>
                                        </div>
                                        <div class="mega-menu-footer mega-menu-footer--brands">
                                            <a href="{{ route('frontend.baiviet') }}">Tất cả bài viết</a>
                                            @foreach($articleTopics->take(2) as $topic)
                                            <a href="{{ route('frontend.baiviet.chude', ['tenchude_slug' => $topic->tenchude_slug]) }}">
                                                {{ $topic->tenchude }}
                                            </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </li>
                            @if($outletRoot)
                            <li><a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $outletRoot->slug]) }}">{{ $display($outletRoot->slug, mb_strtoupper($outletRoot->ten_danhmuc)) }}</a></li>
                            @endif
                        </ul>
                    </nav>
                </div>

                <div class="col-lg-4 col-md-5 header__main-col header__main-col--tools">
                    <form action="{{ route('frontend.sanpham') }}" method="GET" class="header-search-wrapper">
                        <div class="search-input-container">
                            <input type="text" name="keyword" placeholder="tìm kiếm" value="{{ request()->keyword }}" class="search-input-rounded">
                            <button type="submit" class="search-button-rounded"><i class="fa fa-search"></i></button>
                        </div>
                    </form>

                    <div class="user-links d-flex gap-2">
                        <a href="javascript:void(0)" class="user-icon" onclick="openLoginPanel()">
                            <i class="fa fa-user"></i>
                        </a>
                        <a href="{{ route('frontend.giohang') }}" class="wishlist-icon">
                            <i class="fa fa-heart"></i>
                        </a>
                    </div>

                    <a href="{{ route('frontend.giohang') }}" class="cart-icon">
                        <img src="{{ asset('public/img/icon/cart.png') }}" alt="">
                        <span>{{ Cart::count() }}</span>
                    </a>
                </div>
            </div>
            <div class="canvas__open"><i class="fa fa-bars"></i></div>
        </div>
    </div>
</header>

<div id="loginOverlay" class="login-overlay" onclick="closeLoginPanel()"></div>
<div id="loginPanel" class="login-panel">
    <div class="login-header">
        <h3>Đăng nhập / Đăng ký</h3>
        <span class="close-btn" onclick="closeLoginPanel()">&times;</span>
    </div>

    <div class="login-panel-body">
        <p class="login-intro">Tận hưởng quyền truy cập vào sản phẩm, trải nghiệm và ưu đãi dành riêng cho thành viên.</p>

        <div class="social-login">
            <button type="button" aria-label="Đăng nhập bằng Apple"><i class="fa fa-apple"></i></button>
            <button type="button" aria-label="Đăng nhập bằng Facebook"><i class="fa fa-facebook"></i></button>
            <button type="button" aria-label="Đăng nhập bằng Google"><i class="fa fa-google"></i></button>
        </div>

        <div class="login-field">
            <input id="loginEmailInput" type="email" placeholder="Địa chỉ email *">
            <p id="loginEmailError" class="login-error">Vui lòng nhập email hợp lệ.</p>
        </div>

        <label class="login-checkbox">
            <input id="loginAgeConfirm" type="checkbox">
            <span>Có, tôi trên 16 tuổi</span>
        </label>

        <a href="javascript:void(0)" class="login-help-link">Tại sao nó quan trọng?</a>
        <button type="button" class="login-btn" onclick="validateLoginPanel()">Tiếp tục <span aria-hidden="true">&#8594;</span></button>
    </div>
</div>

<script>
    function openLoginPanel() {
        if (typeof setupLoginPanelStepFlow === 'function') {
            setupLoginPanelStepFlow();
        }
        document.getElementById("loginPanel").classList.add("active");
        document.getElementById("loginOverlay").classList.add("active");
    }

    function closeLoginPanel() {
        document.getElementById("loginPanel").classList.remove("active");
        document.getElementById("loginOverlay").classList.remove("active");
    }

    function validateLoginPanel() {
        if (typeof submitLoginEmailStep === 'function') {
            submitLoginEmailStep();
        }
    }

    function setupLoginPanel() {
        if (typeof setupLoginPanelStepFlow === 'function') {
            setupLoginPanelStepFlow();
        }
    }


    document.addEventListener('DOMContentLoaded', setupLoginPanel);
</script>

@php
$loginPanelCurrentUser = Auth::check() ? [
'name' => Auth::user()->name,
'email' => Auth::user()->email,
'account_url' => route('user.hosocanhan'),
'orders_url' => route('user.donhang'),
] : null;
@endphp

<script>
    const loginPanelFlowState = {
        email: '',
        accountExists: null,
        isSubmitting: false,
        isAuthenticated: @json(Auth::check()),
        currentUser: @json($loginPanelCurrentUser),
    };

    const loginPasswordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/;
    const loginPanelUrls = {
        checkEmail: @json(route('auth.email-status')),
        submitPassword: @json(route('auth.panel-submit')),
        accountHome: @json(route('user.hosocanhan')),
        accountOrders: @json(route('user.donhang')),
        logout: @json(route('user.dangxuat')),
        googleLogin: @json(route('google.login')),
    };

    function getLoginPanelContext() {
        const panel = document.getElementById('loginPanel');
        if (!panel) {
            return {};
        }

        const header = panel.querySelector('.login-header');
        const title = header ? header.querySelector('h3') : null;
        let body = panel.querySelector('.login-panel-body');

        if (!body) {
            body = document.createElement('div');
            body.className = 'login-panel-body';

            Array.from(panel.children).forEach((child) => {
                if (child !== header) {
                    child.remove();
                }
            });

            panel.appendChild(body);
        }

        return {
            panel,
            title,
            body
        };
    }

    function renderLoginEmailStep() {
        const {
            panel,
            title,
            body
        } = getLoginPanelContext();
        if (!panel || !title || !body) {
            return;
        }

        loginPanelFlowState.accountExists = null;

        title.innerHTML = '&#272;&#258;NG NH&#7852;P HO&#7862;C &#272;&#258;NG K&Yacute;';
        body.innerHTML = `
            <p class="login-intro">T&#7853;n h&#432;&#7903;ng quy&#7873;n truy c&#7853;p v&agrave;o s&#7843;n ph&#7849;m, tr&#7843;i nghi&#7879;m v&agrave; &#432;u &#273;&atilde;i d&agrave;nh ri&ecirc;ng cho th&agrave;nh vi&ecirc;n.</p>
            <div class="social-login">
                <button type="button">
           <img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/apple.svg" width="30">
        </button>

        <!-- Facebook -->
            <button type="button">
                <img src="{{ asset('public/img/FB-logo.png') }}" alt="FaceBook Logo" width="30">
            </button>
                <a href="${loginPanelUrls.googleLogin}" class="social-login-link" aria-label="Đăng nhập bằng Google">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" width="30" alt="Google Logo">
                </a>
                </div>
            <div class="login-field">
                <input id="loginEmailInput" type="email" autocomplete="email">
                <p id="loginEmailError" class="login-error">Vui l&ograve;ng nh&#7853;p m&#7897;t gi&aacute; tr&#7883; email h&#7907;p l&#7879;.</p>
            </div>
            <label class="login-checkbox">
                <input id="loginAgeConfirm" type="checkbox">
                <span>C&oacute;, t&ocirc;i tr&ecirc;n 16 tu&#7893;i</span>
            </label>
            <p id="loginAgeError" class="login-error">Vui l&ograve;ng x&aacute;c nh&#7853;n b&#7841;n tr&ecirc;n 16 tu&#7893;i.</p>
            <a href="javascript:void(0)" class="login-help-link">T&#7841;i sao n&oacute; quan tr&#7885;ng?</a>
            <button type="button" class="login-btn" onclick="validateLoginPanel()">TI&#7870;P T&#7908;C <span aria-hidden="true">&#8594;</span></button>
        `;

        const emailInput = document.getElementById('loginEmailInput');
        const emailError = document.getElementById('loginEmailError');
        const ageConfirm = document.getElementById('loginAgeConfirm');
        const ageError = document.getElementById('loginAgeError');
        const emailField = emailInput ? emailInput.closest('.login-field') : null;
        const ageLabel = ageConfirm ? ageConfirm.closest('.login-checkbox') : null;

        if (!emailInput || !emailError || !ageConfirm || !ageError || !emailField || !ageLabel) {
            return;
        }

        emailInput.placeholder = '\u0110\u1ecaA CH\u1ec8 EMAIL *';
        emailInput.value = loginPanelFlowState.email;

        emailInput.addEventListener('input', function() {
            const isValid = this.value.trim() !== '' && this.checkValidity();
            this.classList.toggle('is-invalid', !isValid);
            emailError.classList.toggle('active', !isValid);
            emailField.classList.toggle('is-valid', isValid);
        });

        emailInput.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                validateLoginPanel();
            }
        });

        ageConfirm.addEventListener('change', function() {
            ageError.classList.toggle('active', !this.checked);
            ageLabel.classList.toggle('is-valid', this.checked);
        });
    }

    function renderCreatePasswordStep() {
        const {
            panel,
            title,
            body
        } = getLoginPanelContext();
        if (!panel || !title || !body) {
            return;
        }

        const isExistingAccount = loginPanelFlowState.accountExists === true;

        title.innerHTML = isExistingAccount ?
            'CH&Agrave;O M&#7914;NG TR&#7902; L&#7840;I!' :
            'CH&Agrave;O M&#7914;NG &#272;&#7870;N V&#7898;I ADICLUB!';
        body.innerHTML = `
            <p class="login-intro">${isExistingAccount
                ? 'Email n&agrave;y &#273;&atilde; c&oacute; t&agrave;i kho&#7843;n. H&atilde;y nh&#7853;p m&#7853;t kh&#7849;u &#273;&#7875; ti&#7871;p t&#7909;c.'
                : 'T&#7841;o m&#7853;t kh&#7849;u &#273;&#7875; c&oacute; quy&#7873;n truy c&#7853;p &#273;&#7847;y &#273;&#7911; v&agrave;o c&aacute;c quy&#7873;n l&#7907;i c&#7911;a adiClub v&agrave; c&oacute; th&#7875; quy &#273;&#7893;i &#273;i&#7875;m, l&#432;u th&ocirc;ng tin giao h&agrave;ng v&agrave; nhi&#7873;u t&iacute;nh n&#259;ng kh&aacute;c.'}</p>
            <p class="login-email-chip">${loginPanelFlowState.email}</p>
            <div class="login-password-toolbar">
                <button type="button" class="login-back-link" onclick="renderAccountStatusStep()">&larr; Quay l&#7841;i</button>
                <button type="button" class="password-toggle" onclick="toggleLoginPasswordVisibility()"><i class="fa fa-eye"></i> HI&#7878;N</button>
            </div>
            <div class="login-field">
                <input id="loginPasswordInput" type="password" autocomplete="new-password">
            </div>
            <p id="loginPasswordHint" class="login-rule">${isExistingAccount
                ? 'Nh&#7853;p &#273;&uacute;ng m&#7853;t kh&#7849;u c&#7911;a b&#7841;n &#273;&#7875; &#273;&#259;ng nh&#7853;p.'
                : 'T&#7889;i thi&#7875;u 8 k&yacute; t&#7921; v&#7899;i &iacute;t nh&#7845;t m&#7897;t ch&#7919; hoa, m&#7897;t ch&#7919; th&#432;&#7901;ng, m&#7897;t k&yacute; t&#7921; &#273;&#7863;c bi&#7879;t v&agrave; m&#7897;t s&#7889;.'}</p>
            <p id="loginPasswordError" class="login-error"></p>
            <button type="button" class="login-btn" onclick="validatePasswordStep()">${isExistingAccount ? '&#272;&#258;NG NH&#7852;P' : 'T&#7840;O M&#7852;T KH&#7848;U'} <span aria-hidden="true">&#8594;</span></button>
        `;

        const passwordInput = document.getElementById('loginPasswordInput');
        const passwordHint = document.getElementById('loginPasswordHint');
        const passwordError = document.getElementById('loginPasswordError');

        if (!passwordInput || !passwordHint || !passwordError) {
            return;
        }

        passwordInput.placeholder = 'M\u1eadt kh\u1ea9u *';

        passwordInput.addEventListener('input', function() {
            const hasValue = this.value.trim() !== '';
            const isValid = isExistingAccount ? hasValue : loginPasswordPattern.test(this.value);
            this.classList.toggle('is-invalid', hasValue && !isValid);
            passwordHint.classList.toggle('active-error', !isExistingAccount && hasValue && !isValid);
            passwordHint.classList.toggle('is-hidden', !isExistingAccount && hasValue && isValid);
            passwordError.classList.remove('active');
            passwordError.textContent = '';
        });

        passwordInput.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                validatePasswordStep();
            }
        });
    }

    function renderAccountStatusStep() {
        const {
            panel,
            title,
            body
        } = getLoginPanelContext();
        if (!panel || !title || !body) {
            return;
        }

        const isExistingAccount = loginPanelFlowState.accountExists === true;

        title.innerHTML = isExistingAccount ?
            'B&#7840;N &#272;&Atilde; C&Oacute; T&Agrave;I KHO&#7842;N' :
            'B&#7840;N CH&#431;A C&Oacute; T&Agrave;I KHO&#7842;N';
        body.innerHTML = `
            <p class="login-intro">${isExistingAccount
                ? 'Email n&agrave;y &#273;&atilde; t&#7891;n t&#7841;i trong h&#7879; th&#7889;ng. Ti&#7871;p t&#7909;c &#273;&#7875; nh&#7853;p m&#7853;t kh&#7849;u v&agrave; &#273;&#259;ng nh&#7853;p.'
                : 'Email n&agrave;y ch&#432;a c&oacute; t&agrave;i kho&#7843;n. Ti&#7871;p t&#7909;c &#273;&#7875; t&#7841;o m&#7853;t kh&#7849;u v&agrave; ho&agrave;n t&#7845;t &#273;&#259;ng k&yacute;.'}</p>
            <p class="login-email-chip">${loginPanelFlowState.email}</p>
            <div class="login-status-card ${isExistingAccount ? 'is-existing' : 'is-new'}">
                <strong>${isExistingAccount ? '&#272;&atilde; c&oacute; t&agrave;i kho&#7843;n' : 'B&#7841;n ch&#432;a c&oacute; t&agrave;i kho&#7843;n'}</strong>
                <span>${isExistingAccount
                    ? 'H&#7879; th&#7889;ng s&#7869; chuy&#7875;n b&#7841;n sang b&#432;&#7899;c nh&#7853;p m&#7853;t kh&#7849;u.'
                    : 'H&#7879; th&#7889;ng s&#7869; chuy&#7875;n b&#7841;n sang b&#432;&#7899;c t&#7841;o m&#7853;t kh&#7849;u.'}</span>
            </div>
            <div class="login-step-actions">
                <button type="button" class="login-secondary-btn" onclick="renderLoginEmailStep()">&larr; Quay l&#7841;i</button>
                <button type="button" class="login-btn" onclick="renderCreatePasswordStep()">TI&#7870;P T&#7908;C <span aria-hidden="true">&#8594;</span></button>
            </div>
        `;
    }

    function renderMemberPanel() {
        const {
            panel,
            title,
            body
        } = getLoginPanelContext();
        if (!panel || !title || !body) {
            return;
        }

        const currentUser = loginPanelFlowState.currentUser || {
            name: 'adiClub',
            email: loginPanelFlowState.email || '',
            account_url: loginPanelUrls.accountHome,
            orders_url: loginPanelUrls.accountOrders,
        };

        title.innerHTML = 'adiclub';
        body.innerHTML = `
            <div class="member-toolbar">
                <a href="${currentUser.account_url}" class="member-toolbar-link" aria-label="Quan ly tai khoan">
                    <i class="fa fa-cog"></i>
                </a>
                <button type="button" class="member-toolbar-link" aria-label="Thong tin">
                    <i class="fa fa-info-circle"></i>
                </button>
                <button type="button" class="member-toolbar-link" aria-label="Ma QR">
                    <i class="fa fa-qrcode"></i>
                </button>
            </div>
            <div class="member-summary">
                <div class="member-points-icon"><i class="fa fa-star-o"></i></div>
                <div>
                    <div class="member-points-value">0</div>
                <div class="member-points-label">Điểm Cần Dùng</div>
                </div>
            </div>
            <div class="member-menu">
                <a href="${currentUser.orders_url}" class="member-menu-item">
                    <span>ĐƠN HÀNG CỦA TÔI</span>
                    <i class="fa fa-arrow-right"></i>
                </a>
                <a href="${currentUser.account_url}" class="member-menu-item">
                    <span>PHẦN THƯỞNG CỦA TÔI</span>
                    <i class="fa fa-arrow-right"></i>
                </a>
                <a href="${currentUser.account_url}" class="member-menu-item">
                    <span>LỊCH SỬ ĐIỂM</span>
                    <i class="fa fa-arrow-right"></i>
                </a>
            </div>
            <div class="member-tabs">
                <button type="button" class="member-tab is-active">CHỈ DÀNH CHO BẠN</button>
                <button type="button" class="member-tab">DÙNG ĐIỂM</button>
                <button type="button" class="member-tab">TÍCH ĐIỂM</button>
            </div>
            <div class="member-card">
                <div class="member-card-badge">KIẾM 50 ĐIỂM</div>
                <div class="member-card-title">Tải xuống ứng dụng adidas</div>
                <div class="member-card-text">Nhận thông báo về các bản phát hành, khuyến mãi và ưu đãi cho hội viên.</div>
            </div>
            <button type="button" class="member-logout-btn" onclick="submitLoginPanelLogout()">ĐĂNG XUẤT</button>
        `;
    }

    function submitLoginPanelLogout() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = loginPanelUrls.logout;
        form.style.display = 'none';

        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = @json(csrf_token());

        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }

    async function validateLoginPanel() {
        const emailInput = document.getElementById('loginEmailInput');
        const emailError = document.getElementById('loginEmailError');
        const ageConfirm = document.getElementById('loginAgeConfirm');
        const ageError = document.getElementById('loginAgeError');
        const emailField = emailInput ? emailInput.closest('.login-field') : null;
        const ageLabel = ageConfirm ? ageConfirm.closest('.login-checkbox') : null;

        if (!emailInput || !emailError || !ageConfirm || !ageError || !emailField || !ageLabel) {
            return;
        }

        const isValid = emailInput.value.trim() !== '' && emailInput.checkValidity();
        emailInput.classList.toggle('is-invalid', !isValid);
        emailError.classList.toggle('active', !isValid);
        emailField.classList.toggle('is-valid', isValid);
        ageError.classList.toggle('active', !ageConfirm.checked);
        ageLabel.classList.toggle('is-valid', ageConfirm.checked);

        if (!isValid) {
            emailInput.focus();
            return;
        }

        if (!ageConfirm.checked) {
            ageConfirm.focus();
            return;
        }

        loginPanelFlowState.email = emailInput.value.trim();

        try {
            const response = await fetch(loginPanelUrls.checkEmail, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
                body: JSON.stringify({
                    email: loginPanelFlowState.email,
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Không thể kiểm tra email.');
            }

            loginPanelFlowState.accountExists = data.exists === true;
            renderAccountStatusStep();
        } catch (error) {
            emailError.textContent = 'Không thể kiểm tra email. Vui lòng thử lại.';
            emailError.classList.add('active');
            emailInput.classList.add('is-invalid');
            emailField.classList.remove('is-valid');
        }
    }

    function toggleLoginPasswordVisibility() {
        const passwordInput = document.getElementById('loginPasswordInput');
        const toggleButton = document.querySelector('.password-toggle');

        if (!passwordInput || !toggleButton) {
            return;
        }

        const showPassword = passwordInput.type === 'password';
        passwordInput.type = showPassword ? 'text' : 'password';
        toggleButton.innerHTML = showPassword ?
            '<i class="fa fa-eye-slash"></i> &#7848;N' :
            '<i class="fa fa-eye"></i> HI&#7878;N';
    }

    async function validatePasswordStep() {
        const passwordInput = document.getElementById('loginPasswordInput');
        const passwordHint = document.getElementById('loginPasswordHint');
        const passwordError = document.getElementById('loginPasswordError');
        const isExistingAccount = loginPanelFlowState.accountExists === true;

        if (!passwordInput || !passwordHint || !passwordError || !loginPanelFlowState.email) {
            return;
        }

        const isValid = isExistingAccount ?
            passwordInput.value.trim() !== '' :
            loginPasswordPattern.test(passwordInput.value);
        passwordInput.classList.toggle('is-invalid', !isValid);
        passwordHint.classList.toggle('active-error', !isExistingAccount && !isValid);
        passwordHint.classList.toggle('is-hidden', !isExistingAccount && isValid);
        passwordError.classList.remove('active');
        passwordError.textContent = '';

        if (!isValid) {
            passwordInput.focus();
            return;
        }

        if (loginPanelFlowState.isSubmitting) {
            return;
        }

        loginPanelFlowState.isSubmitting = true;

        try {
            const response = await fetch(loginPanelUrls.submitPassword, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
                body: JSON.stringify({
                    email: loginPanelFlowState.email,
                    password: passwordInput.value,
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                const message = data.errors && data.errors.password ?
                    data.errors.password[0] :
                    (data.message || 'Không thể tiếp tục. Vui lòng thử lại.');
                throw new Error(message);
            }

            if (data.user) {
                loginPanelFlowState.isAuthenticated = true;
                loginPanelFlowState.currentUser = data.user;
                loginPanelFlowState.email = data.user.email || loginPanelFlowState.email;
                renderMemberPanel();
                return;
            }
        } catch (error) {
            passwordInput.classList.add('is-invalid');
            passwordError.textContent = error.message || 'Không thể tiếp tục. Vui lòng thử lại.';
            passwordError.classList.add('active');
            passwordInput.focus();
        } finally {
            loginPanelFlowState.isSubmitting = false;
        }
    }

    function setupLoginPanelStepFlow() {
        const panel = document.getElementById('loginPanel');
        if (!panel) {
            return;
        }

        const closeBtn = panel.querySelector('.close-btn');
        if (closeBtn) {
            closeBtn.innerHTML = '&times;';
            closeBtn.setAttribute('aria-label', 'Đóng');
        }

        if (loginPanelFlowState.isAuthenticated) {
            renderMemberPanel();
            return;
        }

        renderLoginEmailStep();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupLoginPanelStepFlow);
    } else {
        setupLoginPanelStepFlow();
    }
</script>

<script>
    const toggle = document.querySelector('.lang-toggle');
    const wrapper = document.querySelector('.lang-wrapper');

    if (toggle && wrapper) {
        toggle.onclick = () => {
            wrapper.classList.toggle('active');
        };

        document.addEventListener('click', function(e) {
            if (!wrapper.contains(e.target)) {
                wrapper.classList.remove('active');
            }
        });
    }
</script>

<script>
    function syncMegaMenuTop() {
        const header = document.querySelector('.header');
        if (!header) return;
        const megaMenuTop = header.offsetHeight;
        document.documentElement.style.setProperty('--mega-menu-top', `${megaMenuTop}px`);
    }

    window.addEventListener('load', syncMegaMenuTop);
    window.addEventListener('resize', syncMegaMenuTop);
</script>

<style>
    .user-icon i {
        font-size: 28px;
    }

    .login-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        z-index: 9998;
    }

    .login-overlay.active {
        display: block;
    }

    .login-panel {
        position: fixed;
        top: 0;
        right: -420px;
        width: 420px;
        height: 100%;
        background: #fff;
        padding: 30px;
        box-shadow: -2px 0 10px rgba(0, 0, 0, 0.2);
        z-index: 9999;
        transition: right 0.3s ease;
        overflow-y: auto;
    }

    .login-panel.active {
        right: 0;
    }

    .login-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 18px;
    }

    .login-header h3 {
        font-size: 22px;
        font-weight: 700;
        margin: 0;
        letter-spacing: 0.04em;
        line-height: 1.2;
    }

    .close-btn {
        width: 42px;
        height: 42px;
        border: none;
        background: transparent;
        font-size: 28px;
        cursor: pointer;
        line-height: 1;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .social-login {
        display: flex;
        gap: 12px;
        margin: 24px 0 18px;

    }

    .social-login button {
        width: 58px;
        height: 50px;
        border: 1px solid #111;
        border-radius: 0;
        background: #fff;
        cursor: pointer;
        font-size: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #111;
    }

    .social-login-link {
        width: 58px;
        height: 50px;
        border: 1px solid #111;
        border-radius: 0;
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .fa-facebook {
        color: #1877f2;
    }

    /* Google */

    /* Apple */
    .fa-apple {
        color: #000;
    }

    .login-intro {
        margin: 0;
        color: #111;
        font-size: 15px;
        line-height: 1.6;
    }

    .login-field {
        position: relative;
        margin-bottom: 14px;
    }

    .login-field.is-valid::after {
        content: '\2713';
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #0a7f2e;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .login-panel input[type="email"],
    .login-panel input[type="password"],
    .login-panel input[type="text"] {
        width: 100%;
        padding: 15px 14px;
        border: 1px solid #7b7b7b;
        border-radius: 2px;
        font-size: 15px;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .login-panel input[type="email"]:focus,
    .login-panel input[type="password"]:focus,
    .login-panel input[type="text"]:focus {
        border-color: #111;
        box-shadow: 0 0 0 2px rgba(17, 17, 17, 0.08);
    }

    .login-field.is-valid input {
        border-color: #0a7f2e;
        box-shadow: 0 0 0 2px rgba(10, 127, 46, 0.08);
        padding-right: 46px;
    }

    .login-panel input[type="email"].is-invalid,
    .login-panel input[type="password"].is-invalid,
    .login-panel input[type="text"].is-invalid {
        border-color: #d92d20;
        border-bottom-width: 2px;
    }

    .login-error {
        display: none;
        margin: 6px 0 0;
        color: #d92d20;
        font-size: 13px;
        line-height: 1.4;
    }

    .login-error.active {
        display: block;
    }

    .login-checkbox {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 14px 0 6px;
        color: #111;
        font-size: 15px;
        line-height: 1.5;
        cursor: pointer;
    }

    .login-checkbox input {
        appearance: none;
        width: 24px;
        height: 24px;
        margin: 2px 0 0;
        flex: 0 0 auto;
        border: 1.5px solid #7b7b7b;
        border-radius: 2px;
        background: #fff;
        position: relative;
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .login-checkbox input::after {
        content: '';
        position: absolute;
        left: 7px;
        top: 3px;
        width: 6px;
        height: 12px;
        border-right: 2px solid #fff;
        border-bottom: 2px solid #fff;
        transform: rotate(45deg);
        opacity: 0;
    }

    .login-checkbox input:focus {
        outline: none;
        box-shadow: 0 0 0 2px rgba(17, 17, 17, 0.08);
    }

    .login-checkbox.is-valid input {
        border-color: #0a7f2e;
        background: #0a7f2e;
        box-shadow: 0 0 0 2px rgba(10, 127, 46, 0.08);
    }

    .login-checkbox.is-valid input::after {
        opacity: 1;
    }

    .login-help-link {
        display: inline-block;
        margin-bottom: 22px;
        color: #111;
        font-size: 15px;
        text-decoration: underline;
    }

    .login-email-chip {
        margin: 0 0 16px;
        padding: 10px 12px;
        border: 1px solid #d6d6d6;
        background: #f8f8f8;
        font-size: 14px;
        color: #111;
        word-break: break-word;
    }

    .login-panel-body {
        display: flex;
        flex-direction: column;
    }

    .login-status-card {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin: 0 0 22px;
        padding: 16px;
        border: 1px solid #111;
        background: #fafafa;
    }

    .login-status-card strong {
        font-size: 18px;
        line-height: 1.3;
        color: #111;
    }

    .login-status-card span {
        font-size: 14px;
        line-height: 1.5;
        color: #4b5563;
    }

    .login-status-card.is-existing {
        border-color: #111;
        background: #f7f7f7;
    }

    .login-status-card.is-new {
        border-color: #0a7f2e;
        background: rgba(10, 127, 46, 0.06);
    }

    .login-step-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .login-secondary-btn {
        width: 100%;
        padding: 14px;
        border: 1px solid #111;
        background: #fff;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .member-toolbar {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-bottom: 18px;
    }

    .member-toolbar-link {
        width: 34px;
        height: 34px;
        border: none;
        background: transparent;
        color: #111;
        font-size: 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        cursor: pointer;
    }

    .member-summary {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 0 -30px 0;
        padding: 22px 30px 18px;
        background: #f5f0df;
        border-top: 1px solid #e5dcc4;
        border-bottom: 1px solid #e5dcc4;
    }

    .member-points-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 3px solid #111;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .member-points-value {
        font-size: 24px;
        font-weight: 700;
        line-height: 1;
    }

    .member-points-label {
        margin-top: 4px;
        font-size: 13px;
    }

    .member-menu {
        margin: 0 -30px;
        padding: 12px 30px 18px;
        background: #f5f0df;
        border-bottom: 1px solid #e5dcc4;
    }

    .member-menu-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        color: #111;
        text-decoration: none;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.08em;
    }

    .member-tabs {
        display: flex;
        gap: 18px;
        margin: 18px -30px 24px;
        padding: 0 30px;
        border-bottom: 1px solid #d8d8d8;
        overflow-x: auto;
    }

    .member-tab {
        position: relative;
        padding: 0 0 12px;
        border: none;
        background: transparent;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.08em;
        white-space: nowrap;
    }

    .member-tab.is-active::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 3px;
        background: #111;
    }

    .member-card {
        position: relative;
        margin-bottom: 16px;
        padding: 26px 20px 18px;
        border: 1px solid #4e9a74;
        background: #fff;
    }

    .member-card-badge {
        position: absolute;
        top: -14px;
        left: 20px;
        padding: 6px 12px;
        background: #5b9f79;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
    }

    .member-card-title {
        margin-bottom: 10px;
        color: #111;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.35;
    }

    .member-card-text {
        color: #2f2f2f;
        font-size: 14px;
        line-height: 1.6;
    }

    .member-logout-btn {
        width: 100%;
        padding: 14px;
        border: 1px solid #111;
        background: #111;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.08em;
        cursor: pointer;
    }

    .login-password-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 6px 0 12px;
    }

    .login-back-link,
    .password-toggle {
        border: none;
        background: transparent;
        padding: 0;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: underline;
    }

    .password-toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .login-rule {
        margin: -2px 0 28px;
        color: #6b7280;
        font-size: 13px;
        line-height: 1.5;
        transition: opacity 0.2s ease;
    }

    .login-rule.active-error {
        color: #d92d20;
    }

    .login-rule.is-hidden {
        display: none;
    }

    .login-btn {
        width: 100%;
        background: #000;
        color: #fff;
        padding: 14px;
        border: none;
        cursor: pointer;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        letter-spacing: 0.04em;
    }

    @media (max-width: 575.98px) {
        .login-panel {
            width: 100%;
            right: -100%;
            padding: 24px 20px;
        }

        .login-password-toolbar {
            gap: 16px;
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
