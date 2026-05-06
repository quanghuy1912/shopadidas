$path = 'resources/views/layouts/partials/header.blade.php'
$lines = [System.Collections.Generic.List[string]](Get-Content -Path $path)
$lines[35] = '                    [''src'' => ''public/img/banner/bannermenu/banner-menu-1.jpg'', ''label'' => null, ''text_link'' => null],'
$lines[36] = '                    [''src'' => ''public/img/banner/bannermenu/banner-menu-4.jpg'', ''label'' => null, ''text_link'' => ''Chấm bi''],'
$lines[276] = '                                                                    @if(!empty($thumb[''text_link'']))'
$lines[277] = '                                                                        <a href="{{ route(''frontend.sanpham'') }}" class="mega-menu-thumb-text-link">{{ $thumb[''text_link''] }}</a>'
$lines[278] = '                                                                    @endif'
Set-Content -Path $path -Value $lines
