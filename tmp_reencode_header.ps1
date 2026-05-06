$path = 'resources/views/layouts/partials/header.blade.php'
$lines = [System.Collections.Generic.List[string]](Get-Content -Path $path)
$replacements = @{
'36' = '                    [''src'' => ''public/img/banner/bannermenu/banner-menu-4.jpg'', ''label'' => null, ''text_link'' => ''Ch?m bi''],'
'50' = '        ''giay'' => ''GIÀY'','
'52' = '        ''nu'' => ''N?'','
'53' = '        ''tre-em'' => ''TR? EM'','
'54' = '        ''the-thao'' => ''TH? THAO'','
'56' = '        ''nam-noi-bat'' => ''N?I B?T'','
'57' = '        ''nam-duoc-yeu-thich-trong-thang'' => ''ÐU?C YÊU THÍCH TRONG THÁNG'','
'59' = '        ''nu-noi-bat'' => ''N?I B?T'','
'60' = '        ''nu-duoc-yeu-thich-trong-thang'' => ''ÐU?C YÊU THÍCH TRONG THÁNG'','
'62' = '        ''tre-em-noi-bat'' => ''N?I B?T'','
'63' = '        ''tre-em-duoc-yeu-thich-trong-thang'' => ''ÐU?C YÊU THÍCH TRONG THÁNG'','
'65' = '        ''nam-giay'' => ''GIÀY'','
'66' = '        ''nam-quan-ao'' => ''QU?N ÁO'','
'67' = '        ''nam-phu-kien'' => ''PH? KI?N'','
'68' = '        ''nam-the-thao'' => ''TH? THAO'','
'69' = '        ''nu-giay'' => ''GIÀY'','
'70' = '        ''nu-quan-ao'' => ''QU?N ÁO'','
'71' = '        ''nu-phu-kien'' => ''PH? KI?N'','
'72' = '        ''nu-the-thao'' => ''TH? THAO'','
'73' = '        ''thanh-thieu-nien-8-16'' => ''THANH THI?U NIÊN (8-16)'','
'74' = '        ''tre-em-4-8'' => ''TR? EM (4-8)'','
'75' = '        ''tre-nho-tre-moi-biet-di-1-4'' => ''TR? NH? & TR? M?I BI?T ÐI (1-4)'','
'76' = '        ''the-thao-tre-em'' => ''TH? THAO'','
'77' = '        ''giay-hang-moi-ve'' => ''GIÀY HÀNG M?I V?'','
'79' = '        ''dong-giay-bieu-tuong'' => ''DÒNG GIÀY BI?U TU?NG'','
'102' = '                ''T?t c? s?n ph?m dành cho nam'','
'103' = '                ''T?t c? giày nam'','
'104' = '                ''T?t c? qu?n áo nam'','
'105' = '                ''T?t c? ph? ki?n dành cho nam'','
'117' = '            ''footer'' => [',
'118' = '                ''T?t c? d? dành cho n?'','
'119' = '                ''T?t c? giày n?'','
'120' = '                ''T?t c? qu?n áo n?'','
'121' = '                ''Ph? ki?n'','
'122' = '                "All Women''s Sports",',
'123' = '            ],',
'133' = '                ''T?t c? s?n ph?m tr? em'','
'134' = '                ''T?t c? s?n ph?m thanh thi?u niên (8 - 16)'','
'135' = '                ''T?t c? s?n ph?m tr? em (4 - 8)'','
'136' = '                ''T?t c? s?n ph?m tr? nh? (1 - 4)'','
'310' = '                                                                <h5>FIFA WORLD CUP 26™ AWAY KITS</h5>',
'311' = '                                                                <p>Trang ph?c sân khách FIFA World Cup 26™ bi?n các bi?u tu?ng qu?c gia thành phong cách b?n có th? m?c m?i ngày.</p>'
}
foreach ($key in $replacements.Keys) { $lines[[int]$key] = $replacements[$key] }
[System.IO.File]::WriteAllLines((Resolve-Path $path), $lines, [System.Text.UTF8Encoding]::new($false))
