$path = 'resources/views/layouts/partials/header.blade.php'
$lines = [System.Collections.Generic.List[string]](Get-Content -Path $path)
$lines.RemoveRange(270, 5)
$newLines = [string[]]@(
'                                                        @if(!empty($promoConfig[''thumbs'']))',
'                                                            <div class="mega-menu-thumb-stack">',
'                                                                @foreach($promoConfig[''thumbs''] as $thumb)',
'                                                                    <a href="{{ route(''frontend.sanpham'') }}" class="mega-menu-thumb mega-menu-thumb--small">',
'                                                                        <img src="{{ asset($thumb[''src'']) }}" alt="{{ $thumb[''label''] ?? ''Mega menu thumb'' }}">',
'                                                                    </a>',
'                                                                    @if(!empty($thumb[''label'']))',
'                                                                        <span class="mega-menu-thumb-label">{{ $thumb[''label''] }}</span>',
'                                                                    @endif',
'                                                                @endforeach',
'                                                            </div>',
'                                                        @endif'
)
$lines.InsertRange(270, $newLines)
Set-Content -Path $path -Value $lines
