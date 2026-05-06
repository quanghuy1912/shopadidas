SELECT slug, ten_danhmuc
FROM danhmuc
WHERE slug IN ('nu', 'tre-em', 'the-thao', 'nam-quan-ao', 'the-thao-bong-da');

SELECT slug, ten_bo_suu_tap
FROM bo_suu_tap
WHERE slug IN ('giay-hang-moi-ve', 'dong-giay-bieu-tuong', 'nam-noi-bat');

SELECT slug, ten_muc
FROM bo_suu_tap_muc
WHERE slug IN (
    'nam-noi-bat-hang-moi-ve',
    'nu-noi-bat-doc-quyen-hoi-vien',
    'nu-yeu-thich-ba-le'
);
