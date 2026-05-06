$path = 'resources/views/layouts/partials/header.blade.php'
$lines = [System.Collections.Generic.List[string]](Get-Content -Path $path)
$lines.Insert(119, "                'Tất cả quần áo nữ',")
$thumbBlock = [string[]]@(
'                                                        @if(!empty($promoConfig[''thumbs'']))',
'                                                            <div class="mega-menu-thumb-stack">',
'                                                                @foreach($promoConfig[''thumbs''] as $thumb)',
'                                                                    @if(!empty($thumb[''text_link'']))',
'                                                                        <a href="{{ route(''frontend.sanpham'') }}" class="mega-menu-thumb-text-link">{{ $thumb[''text_link''] }}</a>',
'                                                                    @endif',
'                                                                    <a href="{{ route(''frontend.sanpham'') }}" class="mega-menu-thumb mega-menu-thumb--small">',
'                                                                        <img src="{{ asset($thumb[''src'']) }}" alt="{{ $thumb[''label''] ?? ''Mega menu thumb'' }}">',
'                                                                    </a>',
'                                                                @endforeach',
'                                                            </div>',
'                                                        @endif'
)
$lines.RemoveRange(270, 12)
$lines.InsertRange(270, $thumbBlock)
$promoBlock = [string[]]@(
'                                                    <div class="mega-menu-promo">',
'                                                        <div class="mega-menu-promo__lead">',
'                                                            <h4>ADIDAS X AUDI REVOLUTION F1 TEAM</h4>',
'                                                            <a href="{{ route(''frontend.sanpham'') }}" class="mega-menu-thumb">',
'                                                                <img src="{{ asset($promoConfig[''side_small''] ?? ''public/img/banner/bannermenu/banner-menu-3.jpg'') }}" alt="Adidas x Audi">',
'                                                            </a>',
'                                                        </div>',
'                                                        <div class="mega-menu-promo__card">',
'                                                            <img src="{{ asset($promoConfig[''side_card''] ?? ''public/img/banner/bannermenu/banner-menu-2.jpg'') }}" alt="FIFA World Cup away kits">',
'                                                            <div class="mega-menu-promo__content">',
'                                                                <h5>FIFA WORLD CUP 26™ AWAY KITS</h5>',
'                                                                <p>Trang phục sân khách FIFA World Cup 26™ biến các biểu tượng quốc gia thành phong cách bạn có thể mặc mỗi ngày.</p>',
'                                                            </div>',
'                                                        </div>',
'                                                    </div>'
)
$lines.RemoveRange(302, 13)
$lines.InsertRange(302, $promoBlock)
Set-Content -Path $path -Value $lines
