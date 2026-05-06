$path = 'resources/views/layouts/partials/header.blade.php'
$lines = [System.Collections.Generic.List[string]](Get-Content -Path $path)
$lines.Insert(119, "                'Tất cả quần áo nữ',")
$lines.RemoveRange(273, 7)
$newThumb = [string[]]@(
'                                                                    @if(!empty($thumb[''text_link'']))',
'                                                                        <a href="{{ route(''frontend.sanpham'') }}" class="mega-menu-thumb-text-link">{{ $thumb[''text_link''] }}</a>',
'                                                                    @endif',
'                                                                    <a href="{{ route(''frontend.sanpham'') }}" class="mega-menu-thumb mega-menu-thumb--small">',
'                                                                        <img src="{{ asset($thumb[''src'']) }}" alt="{{ $thumb[''label''] ?? ''Mega menu thumb'' }}">',
'                                                                    </a>',
'                                                                @endforeach'
)
$lines.InsertRange(273, $newThumb)
$lines.Insert(303, '                                                        <div class="mega-menu-promo__lead">')
$lines.Insert(307, '                                                        </div>')
Set-Content -Path $path -Value $lines
