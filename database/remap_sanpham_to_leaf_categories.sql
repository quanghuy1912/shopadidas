SET NAMES utf8mb4;

-- =========================================================
-- REMAP SANPHAM VE DANH MUC LA
-- Chay file nay sau khi da import database/dulieu.sql.
--
-- Nguyen tac:
-- 1. San pham khong nen dung o danh muc cha.
-- 2. San pham se duoc day ve danh muc la bang ten / slug hien co.
-- 3. Sau moi dot remap, chay cac cau SELECT cuoi file de kiem tra lai.
-- =========================================================

START TRANSACTION;

-- =========================================================
-- A. NHOM NAM > QUAN AO (parent id = 12)
-- =========================================================
UPDATE sanpham
SET danhmuc_id = 121
WHERE danhmuc_id = 12
  AND (
    slug LIKE '%ao-thun%'
    OR slug LIKE '%polo%'
    OR ten_san_pham LIKE '%Áo Thun%'
    OR ten_san_pham LIKE '%ÁO THUN%'
    OR ten_san_pham LIKE '%Polo%'
    OR ten_san_pham LIKE '%POLO%'
    OR ten_san_pham LIKE '%T-shirt%'
  );

UPDATE sanpham
SET danhmuc_id = 122
WHERE danhmuc_id = 12
  AND (
    slug LIKE '%jersey%'
    OR ten_san_pham LIKE '%Jersey%'
  );

UPDATE sanpham
SET danhmuc_id = 123
WHERE danhmuc_id = 12
  AND (
    slug LIKE '%hoodie%'
    OR ten_san_pham LIKE '%hoodie%'
    OR ten_san_pham LIKE '%Hoodie%'
  );

UPDATE sanpham
SET danhmuc_id = 124
WHERE danhmuc_id = 12
  AND (
    slug LIKE '%bo-do-the-thao%'
    OR slug LIKE '%tracksuit%'
    OR ten_san_pham LIKE '%Bộ đồ%'
  );

UPDATE sanpham
SET danhmuc_id = 127
WHERE danhmuc_id = 12
  AND (
    slug LIKE '%short%'
    OR ten_san_pham LIKE '%Quần short%'
    OR ten_san_pham LIKE '%Short%'
  );

UPDATE sanpham
SET danhmuc_id = 128
WHERE danhmuc_id = 12
  AND (
    slug LIKE '%ao-khoac%'
    OR slug LIKE '%jacket%'
    OR ten_san_pham LIKE '%Áo khoác%'
    OR ten_san_pham LIKE '%Jacket%'
  );

UPDATE sanpham
SET danhmuc_id = 129
WHERE danhmuc_id = 12
  AND (
    slug LIKE '%tracksuit%'
    OR ten_san_pham LIKE '%Tracksuit%'
  );

UPDATE sanpham
SET danhmuc_id = 125
WHERE danhmuc_id = 12;

-- =========================================================
-- B. NHOM NU > QUAN AO (parent id = 22)
-- =========================================================
UPDATE sanpham
SET danhmuc_id = 223
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%ao-thun%'
    OR slug LIKE '%croptop%'
    OR slug LIKE '%polo%'
    OR ten_san_pham LIKE '%Áo thun%'
    OR ten_san_pham LIKE '%ÁO THUN%'
    OR ten_san_pham LIKE '%Croptop%'
    OR ten_san_pham LIKE '%Polo%'
    OR ten_san_pham LIKE '%POLO%'
  );

UPDATE sanpham
SET danhmuc_id = 224
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%ao-ni%'
    OR ten_san_pham LIKE '%Áo nỉ%'
  );

UPDATE sanpham
SET danhmuc_id = 225
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%ao-nguc%'
    OR ten_san_pham LIKE '%Áo ngực%'
    OR ten_san_pham LIKE '%bra%'
  );

UPDATE sanpham
SET danhmuc_id = 226
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%jersey%'
    OR ten_san_pham LIKE '%Jersey%'
  );

UPDATE sanpham
SET danhmuc_id = 227
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%hoodie%'
    OR ten_san_pham LIKE '%Hoodie%'
  );

UPDATE sanpham
SET danhmuc_id = 228
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%ao-khoac%'
    OR slug LIKE '%jacket%'
    OR ten_san_pham LIKE '%Áo khoác%'
    OR ten_san_pham LIKE '%Jacket%'
  );

UPDATE sanpham
SET danhmuc_id = 230
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%legging%'
    OR ten_san_pham LIKE '%Legging%'
  );

UPDATE sanpham
SET danhmuc_id = 231
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%short%'
    OR ten_san_pham LIKE '%Quần short%'
    OR ten_san_pham LIKE '%Short%'
  );

UPDATE sanpham
SET danhmuc_id = 232
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%dam%'
    OR ten_san_pham LIKE '%Đầm%'
  );

UPDATE sanpham
SET danhmuc_id = 233
WHERE danhmuc_id = 22
  AND (
    slug LIKE '%chan-vay%'
    OR ten_san_pham LIKE '%Chân váy%'
  );

UPDATE sanpham
SET danhmuc_id = 229
WHERE danhmuc_id = 22;

-- =========================================================
-- C. NHOM NAM > GIAY (parent id = 11)
-- =========================================================
UPDATE sanpham
SET danhmuc_id = 112
WHERE danhmuc_id = 11
  AND (
    slug LIKE '%bong-da%'
    OR ten_san_pham LIKE '%bóng đá%'
  );

UPDATE sanpham
SET danhmuc_id = 113
WHERE danhmuc_id = 11
  AND (
    slug LIKE '%chay%'
    OR slug LIKE '%running%'
    OR ten_san_pham LIKE '%chạy%'
  );

UPDATE sanpham
SET danhmuc_id = 117
WHERE danhmuc_id = 11
  AND (
    slug LIKE '%dep%'
    OR slug LIKE '%sandal%'
    OR ten_san_pham LIKE '%Dép%'
  );

UPDATE sanpham
SET danhmuc_id = 111
WHERE danhmuc_id = 11
  AND (
    slug LIKE '%samba%'
    OR slug LIKE '%gazelle%'
    OR slug LIKE '%campus%'
    OR slug LIKE '%superstar%'
    OR slug LIKE '%stan-smith%'
    OR ten_san_pham LIKE '%Originals%'
  );

-- =========================================================
-- D. NHOM NU > GIAY (parent id = 21)
-- =========================================================
UPDATE sanpham
SET danhmuc_id = 219
WHERE danhmuc_id = 21
  AND (
    slug LIKE '%bong-da%'
    OR ten_san_pham LIKE '%bóng đá%'
  );

UPDATE sanpham
SET danhmuc_id = 212
WHERE danhmuc_id = 21
  AND (
    slug LIKE '%chay%'
    OR slug LIKE '%running%'
    OR ten_san_pham LIKE '%chạy%'
  );

UPDATE sanpham
SET danhmuc_id = 214
WHERE danhmuc_id = 21
  AND (
    slug LIKE '%dep%'
    OR slug LIKE '%sandal%'
    OR ten_san_pham LIKE '%Dép%'
  );

UPDATE sanpham
SET danhmuc_id = 211
WHERE danhmuc_id = 21
  AND (
    slug LIKE '%samba%'
    OR slug LIKE '%gazelle%'
    OR slug LIKE '%campus%'
    OR slug LIKE '%superstar%'
    OR slug LIKE '%stan-smith%'
    OR ten_san_pham LIKE '%Originals%'
  );

COMMIT;

-- =========================================================
-- E. KIEM TRA SAN PHAM CON NAM O DANH MUC CHA
-- Neu con du lieu o day, tiep tuc viet them rule remap cho tung nhom.
-- =========================================================
SELECT
    sp.id,
    sp.ten_san_pham,
    sp.slug,
    sp.doi_tuong,
    sp.danhmuc_id,
    dm.ten_danhmuc,
    dm.slug AS danhmuc_slug
FROM sanpham sp
JOIN danhmuc dm ON dm.id = sp.danhmuc_id
WHERE sp.danhmuc_id IN (1, 2, 3, 4, 5, 6, 11, 12, 13, 14, 21, 22, 23, 24, 31, 32, 33, 34, 41, 42, 43, 44, 45, 46, 47, 51, 52, 53)
ORDER BY sp.danhmuc_id, sp.id;

-- Thong ke nhanh so san pham theo danh muc sau remap.
SELECT
    dm.id,
    dm.ten_danhmuc,
    dm.slug,
    COUNT(sp.id) AS tong_san_pham
FROM danhmuc dm
LEFT JOIN sanpham sp ON sp.danhmuc_id = dm.id
GROUP BY dm.id, dm.ten_danhmuc, dm.slug
HAVING COUNT(sp.id) > 0
ORDER BY dm.id;
