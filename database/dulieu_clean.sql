SET NAMES utf8mb4;

-- Cau truc du lieu goi y cho do an:
-- 1. danhmuc chi luu category that
-- 2. bo_suu_tap luu cac nhom menu / campaign nhu Hang moi ve, Trending, FIFA World Cup...
-- 3. bo_suu_tap_muc luu tung muc con trong cac bo suu tap

-- =========================================================
-- A. DANH MUC THAT
-- =========================================================
INSERT INTO danhmuc (id, ten_danhmuc, slug, parent_id) VALUES
(1, 'Nam', 'nam', NULL),
(2, 'Nu', 'nu', NULL),
(3, 'Tre em', 'tre-em', NULL),
(4, 'The thao', 'the-thao', NULL),
(5, 'Outlet', 'outlet', NULL)
ON DUPLICATE KEY UPDATE
    ten_danhmuc = VALUES(ten_danhmuc),
    slug = VALUES(slug),
    parent_id = VALUES(parent_id);

INSERT INTO danhmuc (id, ten_danhmuc, slug, parent_id) VALUES
(11, 'Giay', 'nam-giay', 1),
(12, 'Quan ao', 'nam-quan-ao', 1),
(13, 'Phu kien', 'nam-phu-kien', 1),
(14, 'The thao', 'nam-the-thao', 1),
(21, 'Giay', 'nu-giay', 2),
(22, 'Quan ao', 'nu-quan-ao', 2),
(23, 'Phu kien', 'nu-phu-kien', 2),
(24, 'The thao', 'nu-the-thao', 2),
(31, 'Thanh thieu nien (8-16)', 'thanh-thieu-nien-8-16', 3),
(32, 'Tre em (4-8)', 'tre-em-4-8', 3),
(33, 'Tre nho & tre moi biet di (1-4)', 'tre-nho-tre-moi-biet-di-1-4', 3),
(34, 'The thao tre em', 'the-thao-tre-em', 3),
(41, 'Bong da', 'the-thao-bong-da', 4),
(42, 'Chay bo', 'the-thao-chay-bo', 4),
(43, 'Tap luyen', 'the-thao-tap-luyen', 4),
(44, 'Bong ro', 'the-thao-bong-ro', 4),
(45, 'Quan vot', 'the-thao-quan-vot', 4),
(46, 'Boi loi', 'the-thao-boi-loi', 4),
(47, 'Danh gon', 'the-thao-danh-gon', 4),
(51, 'Giay outlet', 'outlet-giay', 5),
(52, 'Quan ao outlet', 'outlet-quan-ao', 5),
(53, 'Phu kien outlet', 'outlet-phu-kien', 5)
ON DUPLICATE KEY UPDATE
    ten_danhmuc = VALUES(ten_danhmuc),
    slug = VALUES(slug),
    parent_id = VALUES(parent_id);

INSERT INTO danhmuc (id, ten_danhmuc, slug, parent_id) VALUES
(111, 'Originals', 'nam-giay-originals', 11),
(112, 'Bong da', 'nam-giay-bong-da', 11),
(113, 'Chay bo', 'nam-giay-chay-bo', 11),
(114, 'Tap luyen', 'nam-giay-tap-luyen', 11),
(115, 'Ngoai troi', 'nam-giay-ngoai-troi', 11),
(116, 'Bong ro', 'nam-giay-bong-ro', 11),
(117, 'Dep & dep xo ngon', 'nam-giay-dep-xo-ngon', 11),
(118, 'Quan vot', 'nam-giay-quan-vot', 11),
(119, 'Sportswear', 'nam-giay-sportswear', 11),
(120, 'Walking shoes', 'nam-giay-walking-shoes', 11),
(121, 'Ao thun & ao polo', 'nam-quan-ao-ao-thun-ao-polo', 12),
(122, 'Ao jersey', 'nam-quan-ao-ao-jersey', 12),
(123, 'Ao hoodie', 'nam-quan-ao-ao-hoodie', 12),
(124, 'Bo do the thao', 'nam-quan-ao-bo-do-the-thao', 12),
(125, 'Quan', 'nam-quan-ao-quan', 12),
(126, 'Quan bo', 'nam-quan-ao-quan-bo', 12),
(127, 'Quan short', 'nam-quan-ao-quan-short', 12),
(128, 'Ao khoac', 'nam-quan-ao-ao-khoac', 12),
(129, 'Tracksuits', 'nam-quan-ao-tracksuits', 12),
(131, 'Tat ca tui', 'nam-phu-kien-tat-ca-tui', 13),
(132, 'Tat', 'nam-phu-kien-tat', 13),
(133, 'Mu luoi trai & doi dau', 'nam-phu-kien-mu-luoi-trai-doi-dau', 13),
(134, 'Gang tay', 'nam-phu-kien-gang-tay', 13),
(135, 'Bao ve ong chan & bang buoc', 'nam-phu-kien-bao-ve-ong-chan-bang-buoc', 13),
(136, 'Ball', 'nam-phu-kien-ball', 13),
(141, 'Bong da', 'nam-the-thao-bong-da', 14),
(142, 'Chay', 'nam-the-thao-chay', 14),
(143, 'Tap luyen', 'nam-the-thao-tap-luyen', 14),
(144, 'Basketball', 'nam-the-thao-basketball', 14),
(145, 'Boi loi', 'nam-the-thao-boi-loi', 14),
(146, 'Danh gon', 'nam-the-thao-danh-gon', 14),
(147, 'Quan vot', 'nam-the-thao-quan-vot', 14),
(148, 'Padel', 'nam-the-thao-padel', 14),
(149, 'Pickleball', 'nam-the-thao-pickleball', 14),
(150, 'Cau long', 'nam-the-thao-cau-long', 14),
(151, 'Tren san', 'nam-the-thao-tren-san', 14),
(211, 'Originals', 'nu-giay-originals', 21),
(212, 'Chay bo', 'nu-giay-chay-bo', 21),
(213, 'Tap luyen', 'nu-giay-tap-luyen', 21),
(214, 'Dep & dep xo ngon', 'nu-giay-dep-xo-ngon', 21),
(215, 'Quan vot', 'nu-giay-quan-vot', 21),
(216, 'Sportswear', 'nu-giay-sportswear', 21),
(217, 'Sneakers', 'nu-giay-sneakers', 21),
(218, 'Golf', 'nu-giay-golf', 21),
(219, 'Bong da', 'nu-giay-bong-da', 21),
(220, 'Ngoai troi', 'nu-giay-ngoai-troi', 21),
(221, 'Bong ro', 'nu-giay-bong-ro', 21),
(222, 'Walking shoes', 'nu-giay-walking-shoes', 21),
(223, 'Ao thun & croptop', 'nu-quan-ao-ao-thun-croptop', 22),
(224, 'Ao ni', 'nu-quan-ao-ao-ni', 22),
(225, 'Ao nguc the thao', 'nu-quan-ao-ao-nguc-the-thao', 22),
(226, 'Ao jersey', 'nu-quan-ao-ao-jersey', 22),
(227, 'Ao hoodie', 'nu-quan-ao-ao-hoodie', 22),
(228, 'Ao khoac', 'nu-quan-ao-ao-khoac', 22),
(229, 'Quan', 'nu-quan-ao-quan', 22),
(230, 'Leggings', 'nu-quan-ao-leggings', 22),
(231, 'Quan short', 'nu-quan-ao-quan-short', 22),
(232, 'Dam', 'nu-quan-ao-dam', 22),
(233, 'Chan vay', 'nu-quan-ao-chan-vay', 22),
(234, 'Sportswear', 'nu-quan-ao-sportswear', 22),
(235, 'Co ban', 'nu-quan-ao-co-ban', 22),
(236, 'Tracksuits', 'nu-quan-ao-tracksuits', 22),
(241, 'Tat ca tui', 'nu-phu-kien-tat-ca-tui', 23),
(242, 'Tat', 'nu-phu-kien-tat', 23),
(243, 'Mu luoi trai & doi dau', 'nu-phu-kien-mu-luoi-trai-doi-dau', 23),
(244, 'Gang tay', 'nu-phu-kien-gang-tay', 23),
(251, 'Chay', 'nu-the-thao-chay', 24),
(252, 'Tap luyen', 'nu-the-thao-tap-luyen', 24),
(253, 'Tap yoga', 'nu-the-thao-tap-yoga', 24),
(254, 'Golf', 'nu-the-thao-golf', 24),
(255, 'Bong ro', 'nu-the-thao-bong-ro', 24),
(256, 'Quan vot', 'nu-the-thao-quan-vot', 24),
(257, 'Pickleball', 'nu-the-thao-pickleball', 24),
(258, 'Padel', 'nu-the-thao-padel', 24),
(259, 'Cau long', 'nu-the-thao-cau-long', 24),
(260, 'Tren san', 'nu-the-thao-tren-san', 24),
(311, 'Quan ao be trai', 'thanh-thieu-nien-quan-ao-be-trai', 31),
(312, 'Quan ao be gai', 'thanh-thieu-nien-quan-ao-be-gai', 31),
(313, 'Giay be trai', 'thanh-thieu-nien-giay-be-trai', 31),
(314, 'Giay be gai', 'thanh-thieu-nien-giay-be-gai', 31),
(321, 'Quan ao be trai', 'tre-em-4-8-quan-ao-be-trai', 32),
(322, 'Quan ao be gai', 'tre-em-4-8-quan-ao-be-gai', 32),
(323, 'Giay be trai', 'tre-em-4-8-giay-be-trai', 32),
(324, 'Giay be gai', 'tre-em-4-8-giay-be-gai', 32),
(331, 'New arrivals', 'tre-nho-new-arrivals', 33),
(341, 'Bong da', 'tre-em-the-thao-bong-da', 34),
(342, 'Chay', 'tre-em-the-thao-chay', 34),
(343, 'Danh gon', 'tre-em-the-thao-danh-gon', 34),
(411, 'Giay bong da', 'the-thao-bong-da-giay-bong-da', 41),
(412, 'Ao dau', 'the-thao-bong-da-ao-dau', 41),
(413, 'Bong', 'the-thao-bong-da-bong', 41),
(421, 'Adizero', 'the-thao-chay-bo-adizero', 42),
(422, 'Ultraboost', 'the-thao-chay-bo-ultraboost', 42),
(423, 'Do chay bo', 'the-thao-chay-bo-do-chay-bo', 42),
(431, 'Giay tap', 'the-thao-tap-luyen-giay-tap', 43),
(432, 'Trang phuc gym', 'the-thao-tap-luyen-trang-phuc-gym', 43),
(441, 'Giay bong ro', 'the-thao-bong-ro-giay-bong-ro', 44),
(442, 'Ao bong ro', 'the-thao-bong-ro-ao-bong-ro', 44),
(451, 'Vay tennis', 'the-thao-quan-vot-vay-tennis', 45),
(452, 'Giay tennis', 'the-thao-quan-vot-giay-tennis', 45),
(461, 'Do boi', 'the-thao-boi-loi-do-boi', 46),
(462, 'Phu kien boi', 'the-thao-boi-loi-phu-kien-boi', 46),
(471, 'Giay golf', 'the-thao-danh-gon-giay-golf', 47),
(472, 'Ao golf', 'the-thao-danh-gon-ao-golf', 47),
(511, 'Giay duoi 1 trieu', 'outlet-giay-duoi-1-trieu', 51),
(512, 'Giay size le', 'outlet-giay-size-le', 51),
(521, 'Ao sale 30-50', 'outlet-quan-ao-sale-30-50', 52),
(522, 'Do tap giam gia', 'outlet-quan-ao-do-tap-giam-gia', 52),
(531, 'Mu va tat', 'outlet-phu-kien-mu-va-tat', 53),
(532, 'Tui giam gia', 'outlet-phu-kien-tui-giam-gia', 53)
ON DUPLICATE KEY UPDATE
    ten_danhmuc = VALUES(ten_danhmuc),
    slug = VALUES(slug),
    parent_id = VALUES(parent_id);

-- =========================================================
-- B. BO SUU TAP / MENU NOI BAT
-- =========================================================
INSERT INTO bo_suu_tap (id, nhom_menu, ten_bo_suu_tap, slug, mo_ta, thu_tu, kich_hoat) VALUES
(1, 'giay', 'Giay hang moi ve', 'giay-hang-moi-ve', 'Nhom menu danh cho giay moi ve', 1, 1),
(2, 'giay', 'Trending Shoes', 'trending-shoes', 'Nhom menu trending cho giay', 2, 1),
(3, 'giay', 'Dong giay bieu tuong', 'dong-giay-bieu-tuong', 'Nhom menu cho cac dong giay noi bat', 3, 1),
(4, 'nam', 'Noi bat', 'nam-noi-bat', 'Nhom noi bat cho menu nam', 1, 1),
(5, 'nam', 'Duoc yeu thich trong thang', 'nam-duoc-yeu-thich-trong-thang', 'Nhom yeu thich cho menu nam', 2, 1),
(6, 'nam', 'Sale', 'nam-sale', 'Nhom sale cho menu nam', 3, 1),
(7, 'nu', 'Noi bat', 'nu-noi-bat', 'Nhom noi bat cho menu nu', 1, 1),
(8, 'nu', 'Duoc yeu thich trong thang', 'nu-duoc-yeu-thich-trong-thang', 'Nhom yeu thich cho menu nu', 2, 1),
(9, 'nu', 'Sale', 'nu-sale', 'Nhom sale cho menu nu', 3, 1),
(10, 'tre-em', 'Noi bat', 'tre-em-noi-bat', 'Nhom noi bat cho menu tre em', 1, 1),
(11, 'tre-em', 'Duoc yeu thich trong thang', 'tre-em-duoc-yeu-thich-trong-thang', 'Nhom yeu thich cho menu tre em', 2, 1),
(12, 'tre-em', 'Shop the teens range', 'shop-the-teens-range', 'Nhom quang ba teens range', 3, 1)
ON DUPLICATE KEY UPDATE
    nhom_menu = VALUES(nhom_menu),
    ten_bo_suu_tap = VALUES(ten_bo_suu_tap),
    slug = VALUES(slug),
    mo_ta = VALUES(mo_ta),
    thu_tu = VALUES(thu_tu),
    kich_hoat = VALUES(kich_hoat);

INSERT INTO bo_suu_tap_muc (id, bo_suu_tap_id, danhmuc_id, ten_muc, slug, url_tuy_chon, thu_tu, kich_hoat) VALUES
(1, 1, NULL, 'SL 72', 'giay-hang-moi-ve-sl-72', NULL, 1, 1),
(2, 1, NULL, 'Stan Smith', 'giay-hang-moi-ve-stan-smith', NULL, 2, 1),
(3, 1, NULL, 'Low Profile Collection', 'giay-hang-moi-ve-low-profile-collection', NULL, 3, 1),
(4, 2, NULL, 'Every Day Running', 'trending-shoes-every-day-running', NULL, 1, 1),
(5, 2, NULL, 'Tiep suc duong chay', 'trending-shoes-tiep-suc-duong-chay', NULL, 2, 1),
(6, 2, NULL, 'Race to win', 'trending-shoes-race-to-win', NULL, 3, 1),
(7, 2, NULL, 'Giay di bo', 'trending-shoes-giay-di-bo', NULL, 4, 1),
(8, 3, NULL, 'Samba', 'dong-giay-bieu-tuong-samba', NULL, 1, 1),
(9, 3, NULL, 'Gazelle', 'dong-giay-bieu-tuong-gazelle', NULL, 2, 1),
(10, 3, NULL, 'Campus', 'dong-giay-bieu-tuong-campus', NULL, 3, 1),
(11, 3, NULL, 'Spezial', 'dong-giay-bieu-tuong-spezial', NULL, 4, 1),
(12, 3, NULL, 'Superstar', 'dong-giay-bieu-tuong-superstar', NULL, 5, 1),
(13, 4, NULL, 'Hang moi ve', 'nam-noi-bat-hang-moi-ve', NULL, 1, 1),
(14, 4, NULL, 'Doc quyen hoi vien', 'nam-noi-bat-doc-quyen-hoi-vien', NULL, 2, 1),
(15, 5, NULL, 'FIFA WORLD CUP 26 KITS', 'nam-yeu-thich-fifa-world-cup-26-kits', NULL, 1, 1),
(16, 5, NULL, 'Hybrid', 'nam-yeu-thich-hybrid', NULL, 2, 1),
(17, 5, NULL, 'Slide into Summer', 'nam-yeu-thich-slide-into-summer', NULL, 3, 1),
(18, 5, NULL, 'T-Toe Collection', 'nam-yeu-thich-t-toe-collection', NULL, 4, 1),
(19, 5, NULL, 'Padel', 'nam-yeu-thich-padel', NULL, 5, 1),
(20, 5, NULL, 'CHOOSE ONE - Predator or F50', 'nam-yeu-thich-choose-one-predator-or-f50', NULL, 6, 1),
(21, 6, 51, 'Giay', 'nam-sale-giay', NULL, 1, 1),
(22, 6, 52, 'Quan ao', 'nam-sale-quan-ao', NULL, 2, 1),
(23, 6, 53, 'Phu kien', 'nam-sale-phu-kien', NULL, 3, 1),
(24, 6, NULL, 'Last Sizes', 'nam-sale-last-sizes', NULL, 4, 1),
(25, 7, NULL, 'Hang moi ve', 'nu-noi-bat-hang-moi-ve', NULL, 1, 1),
(26, 7, NULL, 'Doc quyen hoi vien', 'nu-noi-bat-doc-quyen-hoi-vien', NULL, 2, 1),
(27, 8, NULL, 'Street Wear', 'nu-yeu-thich-street-wear', NULL, 1, 1),
(28, 8, NULL, 'FIFA WORLD CUP 26 KITS', 'nu-yeu-thich-fifa-world-cup-26-kits', NULL, 2, 1),
(29, 8, NULL, 'Hybrid', 'nu-yeu-thich-hybrid', NULL, 3, 1),
(30, 8, NULL, 'Ba le', 'nu-yeu-thich-ba-le', NULL, 4, 1),
(31, 8, NULL, 'Slide into Summer', 'nu-yeu-thich-slide-into-summer', NULL, 5, 1),
(32, 8, NULL, 'T-toe Collection', 'nu-yeu-thich-t-toe-collection', NULL, 6, 1),
(33, 8, NULL, 'Padel', 'nu-yeu-thich-padel', NULL, 7, 1),
(34, 8, NULL, 'CHOOSE ONE - Predator or F50', 'nu-yeu-thich-choose-one-predator-or-f50', NULL, 8, 1),
(35, 9, 51, 'Giay', 'nu-sale-giay', NULL, 1, 1),
(36, 9, 52, 'Quan ao', 'nu-sale-quan-ao', NULL, 2, 1),
(37, 9, 53, 'Phu kien', 'nu-sale-phu-kien', NULL, 3, 1),
(38, 9, NULL, 'Last Sizes', 'nu-sale-last-sizes', NULL, 4, 1),
(39, 10, NULL, 'Moi cho tre em', 'tre-em-noi-bat-moi-cho-tre-em', NULL, 1, 1),
(40, 11, NULL, 'Disney Collection', 'tre-em-yeu-thich-disney-collection', NULL, 1, 1),
(41, 11, NULL, 'Football Boots', 'tre-em-yeu-thich-football-boots', NULL, 2, 1),
(42, 11, NULL, 'Summer Sandals', 'tre-em-yeu-thich-summer-sandals', NULL, 3, 1),
(43, 11, NULL, 'Smiley', 'tre-em-yeu-thich-smiley', NULL, 4, 1),
(44, 11, NULL, 'CHOOSE ONE - Predator or F50', 'tre-em-yeu-thich-choose-one-predator-or-f50', NULL, 5, 1),
(45, 12, NULL, 'Teen outfits', 'shop-the-teens-range-teen-outfits', NULL, 1, 1)
ON DUPLICATE KEY UPDATE
    bo_suu_tap_id = VALUES(bo_suu_tap_id),
    danhmuc_id = VALUES(danhmuc_id),
    ten_muc = VALUES(ten_muc),
    slug = VALUES(slug),
    url_tuy_chon = VALUES(url_tuy_chon),
    thu_tu = VALUES(thu_tu),
    kich_hoat = VALUES(kich_hoat);
-- =========================================================
-- C. CHUAN HOA TEN HIEN THI CO DAU + BO SUNG MUC THIEU
-- =========================================================
INSERT INTO danhmuc (id, ten_danhmuc, slug, parent_id)
SELECT 261, 'GIÀY "MUST-HAVE"', 'nu-giay-must-have', 21
WHERE NOT EXISTS (SELECT 1 FROM danhmuc WHERE slug = 'nu-giay-must-have');

UPDATE danhmuc SET ten_danhmuc = 'Nữ' WHERE slug = 'nu';
UPDATE danhmuc SET ten_danhmuc = 'Trẻ em' WHERE slug = 'tre-em';
UPDATE danhmuc SET ten_danhmuc = 'Thể thao' WHERE slug = 'the-thao';
UPDATE danhmuc SET ten_danhmuc = 'Quần áo' WHERE slug IN ('nam-quan-ao', 'nu-quan-ao');
UPDATE danhmuc SET ten_danhmuc = 'Phụ kiện' WHERE slug IN ('nam-phu-kien', 'nu-phu-kien');
UPDATE danhmuc SET ten_danhmuc = 'Được yêu thích trong tháng' WHERE slug = 'duoc-yeu-thich-trong-thang-tre-em';
UPDATE danhmuc SET ten_danhmuc = 'Thanh thiếu niên (8-16)' WHERE slug = 'thanh-thieu-nien-8-16';
UPDATE danhmuc SET ten_danhmuc = 'Trẻ em (4-8)' WHERE slug = 'tre-em-4-8';
UPDATE danhmuc SET ten_danhmuc = 'Trẻ nhỏ & trẻ mới biết đi (1-4)' WHERE slug = 'tre-nho-tre-moi-biet-di-1-4';
UPDATE danhmuc SET ten_danhmuc = 'Áo thun & Áo polo' WHERE slug = 'nam-quan-ao-ao-thun-ao-polo';
UPDATE danhmuc SET ten_danhmuc = 'Áo jersey' WHERE slug IN ('nam-quan-ao-ao-jersey', 'nu-quan-ao-ao-jersey');
UPDATE danhmuc SET ten_danhmuc = 'Áo hoodie' WHERE slug = 'nam-quan-ao-ao-hoodie';
UPDATE danhmuc SET ten_danhmuc = 'Áo hoodie' WHERE slug = 'nu-quan-ao-ao-hoodie';
UPDATE danhmuc SET ten_danhmuc = 'Áo thun & croptop' WHERE slug = 'nu-quan-ao-ao-thun-croptop';
UPDATE danhmuc SET ten_danhmuc = 'Áo nỉ' WHERE slug = 'nu-quan-ao-ao-ni';
UPDATE danhmuc SET ten_danhmuc = 'Áo ngực thể thao' WHERE slug = 'nu-quan-ao-ao-nguc-the-thao';
UPDATE danhmuc SET ten_danhmuc = 'Áo khoác' WHERE slug IN ('nam-quan-ao-ao-khoac', 'nu-quan-ao-ao-khoac');
UPDATE danhmuc SET ten_danhmuc = 'Quần bó' WHERE slug = 'nam-quan-ao-quan-bo';
UPDATE danhmuc SET ten_danhmuc = 'Quần short' WHERE slug IN ('nam-quan-ao-quan-short', 'nu-quan-ao-quan-short');
UPDATE danhmuc SET ten_danhmuc = 'Chân váy' WHERE slug = 'nu-quan-ao-chan-vay';
UPDATE danhmuc SET ten_danhmuc = 'Cơ bản' WHERE slug = 'nu-quan-ao-co-ban';
UPDATE danhmuc SET ten_danhmuc = 'Tất cả túi' WHERE slug IN ('nam-phu-kien-tat-ca-tui', 'nu-phu-kien-tat-ca-tui');
UPDATE danhmuc SET ten_danhmuc = 'Tất' WHERE slug IN ('nam-phu-kien-tat', 'nu-phu-kien-tat');
UPDATE danhmuc SET ten_danhmuc = 'Mũ lưỡi trai & Đội đầu' WHERE slug IN ('nam-phu-kien-mu-luoi-trai-doi-dau', 'nu-phu-kien-mu-luoi-trai-doi-dau');
UPDATE danhmuc SET ten_danhmuc = 'Găng tay' WHERE slug IN ('nam-phu-kien-gang-tay', 'nu-phu-kien-gang-tay');
UPDATE danhmuc SET ten_danhmuc = 'Bóng đá' WHERE slug IN ('nam-the-thao-bong-da', 'nu-giay-bong-da', 'tre-em-the-thao-bong-da', 'the-thao-bong-da');
UPDATE danhmuc SET ten_danhmuc = 'Chạy bộ' WHERE slug IN ('nam-giay-chay-bo', 'nu-giay-chay-bo', 'the-thao-chay-bo');
UPDATE danhmuc SET ten_danhmuc = 'Tập luyện' WHERE slug IN ('nam-giay-tap-luyen', 'nu-giay-tap-luyen', 'nu-the-thao-tap-luyen', 'the-thao-tap-luyen');
UPDATE danhmuc SET ten_danhmuc = 'Dép & Dép xỏ ngón' WHERE slug IN ('nam-giay-dep-xo-ngon', 'nu-giay-dep-xo-ngon');
UPDATE danhmuc SET ten_danhmuc = 'Quần vợt' WHERE slug IN ('nam-giay-quan-vot', 'nu-giay-quan-vot', 'nu-the-thao-quan-vot', 'the-thao-quan-vot');
UPDATE danhmuc SET ten_danhmuc = 'Giày sneaker đen' WHERE slug = 'nu-giay-sneakers';
UPDATE danhmuc SET ten_danhmuc = 'Ngoài trời' WHERE slug IN ('nam-giay-ngoai-troi', 'nu-giay-ngoai-troi');
UPDATE danhmuc SET ten_danhmuc = 'Bóng rổ' WHERE slug IN ('nam-giay-bong-ro', 'nu-giay-bong-ro', 'nu-the-thao-bong-ro', 'the-thao-bong-ro');
UPDATE danhmuc SET ten_danhmuc = 'Cầu lông' WHERE slug = 'nu-the-thao-cau-long';
UPDATE danhmuc SET ten_danhmuc = 'Trên sân' WHERE slug = 'nu-the-thao-tren-san';

UPDATE bo_suu_tap SET ten_bo_suu_tap = 'Giày hàng mới về' WHERE slug = 'giay-hang-moi-ve';
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'Dòng giày biểu tượng' WHERE slug = 'dong-giay-bieu-tuong';
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'Nổi bật' WHERE slug IN ('nam-noi-bat', 'nu-noi-bat', 'tre-em-noi-bat');
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'Được yêu thích trong tháng' WHERE slug IN ('nam-duoc-yeu-thich-trong-thang', 'nu-duoc-yeu-thich-trong-thang', 'tre-em-duoc-yeu-thich-trong-thang');
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'Sale' WHERE slug IN ('nam-sale', 'nu-sale');

UPDATE bo_suu_tap_muc SET ten_muc = 'Hàng Mới Về' WHERE slug IN ('nam-noi-bat-hang-moi-ve', 'nu-noi-bat-hang-moi-ve');
UPDATE bo_suu_tap_muc SET ten_muc = 'Độc quyền hội viên' WHERE slug IN ('nam-noi-bat-doc-quyen-hoi-vien', 'nu-noi-bat-doc-quyen-hoi-vien');
UPDATE bo_suu_tap_muc SET ten_muc = 'Ba lê' WHERE slug = 'nu-yeu-thich-ba-le';
UPDATE bo_suu_tap_muc SET ten_muc = 'Tất cả túi' WHERE slug IN ('nam-sale-quan-ao', 'nu-sale-quan-ao');
UPDATE bo_suu_tap_muc SET ten_muc = 'Quần áo' WHERE slug IN ('nam-sale-quan-ao', 'nu-sale-quan-ao');
UPDATE bo_suu_tap_muc SET ten_muc = 'Phụ kiện' WHERE slug IN ('nam-sale-phu-kien', 'nu-sale-phu-kien');

-- =========================================================
-- D. BO SUNG ROOT GIAY + CHUAN HOA TEN DANH MUC CO DAU
-- =========================================================
INSERT INTO danhmuc (id, ten_danhmuc, slug, parent_id)
SELECT 6, 'GIÀY', 'giay', NULL
WHERE NOT EXISTS (SELECT 1 FROM danhmuc WHERE slug = 'giay');

UPDATE danhmuc SET ten_danhmuc = 'NAM' WHERE slug = 'nam';
UPDATE danhmuc SET ten_danhmuc = 'NỮ' WHERE slug = 'nu';
UPDATE danhmuc SET ten_danhmuc = 'TRẺ EM' WHERE slug = 'tre-em';
UPDATE danhmuc SET ten_danhmuc = 'THỂ THAO' WHERE slug = 'the-thao';
UPDATE danhmuc SET ten_danhmuc = 'OUTLET' WHERE slug = 'outlet';
UPDATE danhmuc SET ten_danhmuc = 'GIÀY' WHERE slug IN ('giay', 'nam-giay', 'nu-giay');
UPDATE danhmuc SET ten_danhmuc = 'QUẦN ÁO' WHERE slug IN ('nam-quan-ao', 'nu-quan-ao');
UPDATE danhmuc SET ten_danhmuc = 'PHỤ KIỆN' WHERE slug IN ('nam-phu-kien', 'nu-phu-kien');
UPDATE danhmuc SET ten_danhmuc = 'THỂ THAO' WHERE slug IN ('nam-the-thao', 'nu-the-thao', 'the-thao-tre-em');
UPDATE danhmuc SET ten_danhmuc = 'THANH THIẾU NIÊN (8-16)' WHERE slug = 'thanh-thieu-nien-8-16';
UPDATE danhmuc SET ten_danhmuc = 'TRẺ EM (4-8)' WHERE slug = 'tre-em-4-8';
UPDATE danhmuc SET ten_danhmuc = 'TRẺ NHỎ & TRẺ MỚI BIẾT ĐI (1-4)' WHERE slug = 'tre-nho-tre-moi-biet-di-1-4';
UPDATE danhmuc SET ten_danhmuc = 'Áo thun & Áo polo' WHERE slug = 'nam-quan-ao-ao-thun-ao-polo';
UPDATE danhmuc SET ten_danhmuc = 'Áo jersey' WHERE slug IN ('nam-quan-ao-ao-jersey', 'nu-quan-ao-ao-jersey');
UPDATE danhmuc SET ten_danhmuc = 'Áo hoodie' WHERE slug IN ('nam-quan-ao-ao-hoodie', 'nu-quan-ao-ao-hoodie');
UPDATE danhmuc SET ten_danhmuc = 'Áo thun & croptop' WHERE slug = 'nu-quan-ao-ao-thun-croptop';
UPDATE danhmuc SET ten_danhmuc = 'Áo nỉ' WHERE slug = 'nu-quan-ao-ao-ni';
UPDATE danhmuc SET ten_danhmuc = 'Áo ngực thể thao' WHERE slug = 'nu-quan-ao-ao-nguc-the-thao';
UPDATE danhmuc SET ten_danhmuc = 'Áo khoác' WHERE slug IN ('nam-quan-ao-ao-khoac', 'nu-quan-ao-ao-khoac');
UPDATE danhmuc SET ten_danhmuc = 'Bộ đồ thể thao' WHERE slug = 'nam-quan-ao-bo-do-the-thao';
UPDATE danhmuc SET ten_danhmuc = 'Quần bó' WHERE slug = 'nam-quan-ao-quan-bo';
UPDATE danhmuc SET ten_danhmuc = 'Quần short' WHERE slug IN ('nam-quan-ao-quan-short', 'nu-quan-ao-quan-short');
UPDATE danhmuc SET ten_danhmuc = 'Chân váy' WHERE slug = 'nu-quan-ao-chan-vay';
UPDATE danhmuc SET ten_danhmuc = 'Cơ bản' WHERE slug = 'nu-quan-ao-co-ban';
UPDATE danhmuc SET ten_danhmuc = 'Tất cả túi' WHERE slug IN ('nam-phu-kien-tat-ca-tui', 'nu-phu-kien-tat-ca-tui');
UPDATE danhmuc SET ten_danhmuc = 'Tất' WHERE slug IN ('nam-phu-kien-tat', 'nu-phu-kien-tat');
UPDATE danhmuc SET ten_danhmuc = 'Mũ lưỡi trai & Đội đầu' WHERE slug IN ('nam-phu-kien-mu-luoi-trai-doi-dau', 'nu-phu-kien-mu-luoi-trai-doi-dau');
UPDATE danhmuc SET ten_danhmuc = 'Găng tay' WHERE slug IN ('nam-phu-kien-gang-tay', 'nu-phu-kien-gang-tay');
UPDATE danhmuc SET ten_danhmuc = 'Bóng đá' WHERE slug IN ('nam-giay-bong-da', 'nu-giay-bong-da', 'nam-the-thao-bong-da', 'tre-em-the-thao-bong-da', 'the-thao-bong-da');
UPDATE danhmuc SET ten_danhmuc = 'Chạy bộ' WHERE slug IN ('nam-giay-chay-bo', 'nu-giay-chay-bo', 'the-thao-chay-bo');
UPDATE danhmuc SET ten_danhmuc = 'Tập luyện' WHERE slug IN ('nam-giay-tap-luyen', 'nu-giay-tap-luyen', 'nu-the-thao-tap-luyen', 'the-thao-tap-luyen');
UPDATE danhmuc SET ten_danhmuc = 'Dép & Dép xỏ ngón' WHERE slug IN ('nam-giay-dep-xo-ngon', 'nu-giay-dep-xo-ngon');
UPDATE danhmuc SET ten_danhmuc = 'Quần vợt' WHERE slug IN ('nam-giay-quan-vot', 'nu-giay-quan-vot', 'nu-the-thao-quan-vot', 'the-thao-quan-vot');
UPDATE danhmuc SET ten_danhmuc = 'Giày sneaker đen' WHERE slug = 'nu-giay-sneakers';
UPDATE danhmuc SET ten_danhmuc = 'Ngoài trời' WHERE slug IN ('nam-giay-ngoai-troi', 'nu-giay-ngoai-troi');
UPDATE danhmuc SET ten_danhmuc = 'Bóng rổ' WHERE slug IN ('nam-giay-bong-ro', 'nu-giay-bong-ro', 'nu-the-thao-bong-ro', 'the-thao-bong-ro');
UPDATE danhmuc SET ten_danhmuc = 'Cầu lông' WHERE slug = 'nu-the-thao-cau-long';
UPDATE danhmuc SET ten_danhmuc = 'Trên sân' WHERE slug = 'nu-the-thao-tren-san';
UPDATE danhmuc SET ten_danhmuc = 'Áo đấu' WHERE slug = 'the-thao-bong-da-ao-dau';
UPDATE danhmuc SET ten_danhmuc = 'Đồ bơi' WHERE slug = 'the-thao-boi-loi-do-boi';
UPDATE danhmuc SET ten_danhmuc = 'Phụ kiện bơi' WHERE slug = 'the-thao-boi-loi-phu-kien-boi';
UPDATE danhmuc SET ten_danhmuc = 'Giày golf' WHERE slug = 'the-thao-danh-gon-giay-golf';
UPDATE danhmuc SET ten_danhmuc = 'Áo golf' WHERE slug = 'the-thao-danh-gon-ao-golf';

UPDATE bo_suu_tap SET ten_bo_suu_tap = 'GIÀY HÀNG MỚI VỀ' WHERE slug = 'giay-hang-moi-ve';
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'TRENDING SHOES' WHERE slug = 'trending-shoes';
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'DÒNG GIÀY BIỂU TƯỢNG' WHERE slug = 'dong-giay-bieu-tuong';
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'NỔI BẬT' WHERE slug IN ('nam-noi-bat', 'nu-noi-bat', 'tre-em-noi-bat');
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'ĐƯỢC YÊU THÍCH TRONG THÁNG' WHERE slug IN ('nam-duoc-yeu-thich-trong-thang', 'nu-duoc-yeu-thich-trong-thang', 'tre-em-duoc-yeu-thich-trong-thang');
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'SALE' WHERE slug IN ('nam-sale', 'nu-sale');
UPDATE bo_suu_tap SET ten_bo_suu_tap = 'SHOP THE TEENS RANGE' WHERE slug = 'shop-the-teens-range';

UPDATE bo_suu_tap_muc SET ten_muc = 'Hàng Mới Về' WHERE slug IN ('nam-noi-bat-hang-moi-ve', 'nu-noi-bat-hang-moi-ve');
UPDATE bo_suu_tap_muc SET ten_muc = 'Độc quyền hội viên' WHERE slug IN ('nam-noi-bat-doc-quyen-hoi-vien', 'nu-noi-bat-doc-quyen-hoi-vien');
UPDATE bo_suu_tap_muc SET ten_muc = 'Tiếp sức đường chạy' WHERE slug = 'trending-shoes-tiep-suc-duong-chay';
UPDATE bo_suu_tap_muc SET ten_muc = 'Giày đi bộ' WHERE slug = 'trending-shoes-giay-di-bo';
UPDATE bo_suu_tap_muc SET ten_muc = 'Ba lê' WHERE slug = 'nu-yeu-thich-ba-le';
UPDATE bo_suu_tap_muc SET ten_muc = 'Quần áo' WHERE slug IN ('nam-sale-quan-ao', 'nu-sale-quan-ao');
UPDATE bo_suu_tap_muc SET ten_muc = 'Phụ kiện' WHERE slug IN ('nam-sale-phu-kien', 'nu-sale-phu-kien');
UPDATE bo_suu_tap_muc SET ten_muc = 'Mới Cho Trẻ Em' WHERE slug = 'tre-em-noi-bat-moi-cho-tre-em';

-- =========================================================
-- D. CHUAN HOA THU TU SLUG CAP 3
-- Quy uoc moi: doi-tuong + muc-con + muc-cha
-- Vi du: nam-ao-hoodie-quan-ao
-- =========================================================
UPDATE danhmuc SET slug = 'nam-ao-thun-ao-polo-quan-ao' WHERE slug = 'nam-quan-ao-ao-thun-ao-polo';
UPDATE danhmuc SET slug = 'nam-ao-jersey-quan-ao' WHERE slug = 'nam-quan-ao-ao-jersey';
UPDATE danhmuc SET slug = 'nam-ao-hoodie-quan-ao' WHERE slug = 'nam-quan-ao-ao-hoodie';
UPDATE danhmuc SET slug = 'nam-bo-do-the-thao-quan-ao' WHERE slug = 'nam-quan-ao-bo-do-the-thao';
UPDATE danhmuc SET slug = 'nam-quan-quan-ao' WHERE slug = 'nam-quan-ao-quan';
UPDATE danhmuc SET slug = 'nam-quan-bo-quan-ao' WHERE slug = 'nam-quan-ao-quan-bo';
UPDATE danhmuc SET slug = 'nam-quan-short-quan-ao' WHERE slug = 'nam-quan-ao-quan-short';
UPDATE danhmuc SET slug = 'nam-ao-khoac-quan-ao' WHERE slug = 'nam-quan-ao-ao-khoac';
UPDATE danhmuc SET slug = 'nam-tracksuits-quan-ao' WHERE slug = 'nam-quan-ao-tracksuits';
UPDATE danhmuc SET slug = 'nu-ao-thun-croptop-quan-ao' WHERE slug = 'nu-quan-ao-ao-thun-croptop';
UPDATE danhmuc SET slug = 'nu-ao-ni-quan-ao' WHERE slug = 'nu-quan-ao-ao-ni';
UPDATE danhmuc SET slug = 'nu-ao-nguc-the-thao-quan-ao' WHERE slug = 'nu-quan-ao-ao-nguc-the-thao';
UPDATE danhmuc SET slug = 'nu-ao-jersey-quan-ao' WHERE slug = 'nu-quan-ao-ao-jersey';
UPDATE danhmuc SET slug = 'nu-ao-hoodie-quan-ao' WHERE slug = 'nu-quan-ao-ao-hoodie';
UPDATE danhmuc SET slug = 'nu-ao-khoac-quan-ao' WHERE slug = 'nu-quan-ao-ao-khoac';
UPDATE danhmuc SET slug = 'nu-quan-quan-ao' WHERE slug = 'nu-quan-ao-quan';
UPDATE danhmuc SET slug = 'nu-leggings-quan-ao' WHERE slug = 'nu-quan-ao-leggings';
UPDATE danhmuc SET slug = 'nu-quan-short-quan-ao' WHERE slug = 'nu-quan-ao-quan-short';
UPDATE danhmuc SET slug = 'nu-dam-quan-ao' WHERE slug = 'nu-quan-ao-dam';
UPDATE danhmuc SET slug = 'nu-chan-vay-quan-ao' WHERE slug = 'nu-quan-ao-chan-vay';
UPDATE danhmuc SET slug = 'nu-sportswear-quan-ao' WHERE slug = 'nu-quan-ao-sportswear';
UPDATE danhmuc SET slug = 'nu-co-ban-quan-ao' WHERE slug = 'nu-quan-ao-co-ban';
UPDATE danhmuc SET slug = 'nu-tracksuits-quan-ao' WHERE slug = 'nu-quan-ao-tracksuits';

-- =========================================================
-- E. HANG SAN XUAT CHUAN CHO SHOP ADIDAS
-- Adidas la brand me duy nhat.
-- Originals / Sportswear / Terrex / Y-3 duoc xu ly o menu nhan hieu.
-- =========================================================
INSERT INTO hangsanxuat (id, ten_hang, slug, hinh_anh) VALUES
(1, 'Adidas', 'adidas', 'public/img/logo-adidas.png')
ON DUPLICATE KEY UPDATE
    ten_hang = VALUES(ten_hang),
    slug = VALUES(slug),
    hinh_anh = VALUES(hinh_anh);

-- =========================================================
-- F. MENU CAC NHAN HIEU
-- Nhom brands dung cho mega menu "CAC NHAN HIEU" giong mau Adidas.
-- =========================================================
INSERT INTO bo_suu_tap (id, nhom_menu, ten_bo_suu_tap, slug, mo_ta, thu_tu, kich_hoat) VALUES
(101, 'brands', 'Originals', 'originals', 'Nhan hieu con Originals trong he thong Adidas', 1, 1),
(102, 'brands', 'Adidas Sportswear', 'adidas-thuong-ngay', 'Dong san pham mac thuong ngay cua Adidas', 2, 1),
(103, 'brands', 'Terrex', 'terrex', 'Dong san pham outdoor va adventure cua Adidas', 3, 1),
(104, 'brands', 'Du an hop tac', 'du-an-hop-tac', 'Cac du an hop tac va capsule collection cua Adidas', 4, 1)
ON DUPLICATE KEY UPDATE
    nhom_menu = VALUES(nhom_menu),
    ten_bo_suu_tap = VALUES(ten_bo_suu_tap),
    slug = VALUES(slug),
    mo_ta = VALUES(mo_ta),
    thu_tu = VALUES(thu_tu),
    kich_hoat = VALUES(kich_hoat);

INSERT INTO bo_suu_tap_muc (id, bo_suu_tap_id, danhmuc_id, ten_muc, slug, url_tuy_chon, thu_tu, kich_hoat) VALUES
(1001, 101, NULL, 'Hang moi ve', 'brands-originals-hang-moi-ve', NULL, 1, 1),
(1002, 101, 11, 'Giay', 'brands-originals-giay', NULL, 2, 1),
(1003, 101, 12, 'Quan ao', 'brands-originals-quan-ao', NULL, 3, 1),
(1004, 101, 13, 'Phu kien', 'brands-originals-phu-kien', NULL, 4, 1),
(1005, 101, NULL, 'Superstar', 'brands-originals-superstar', NULL, 5, 1),
(1006, 101, NULL, 'Samba', 'brands-originals-samba', NULL, 6, 1),
(1007, 101, NULL, 'Gazelle', 'brands-originals-gazelle', NULL, 7, 1),
(1008, 101, NULL, 'Spezial', 'brands-originals-spezial', NULL, 8, 1),
(1009, 101, NULL, 'SL 72', 'brands-originals-sl-72', NULL, 9, 1),
(1010, 101, NULL, 'Street Wear', 'brands-originals-street-wear', NULL, 10, 1),
(1011, 101, NULL, 'Bo suu tap Premium', 'brands-originals-premium', NULL, 11, 1),
(1012, 101, NULL, 'Bo suu tap T-Toe', 'brands-originals-t-toe', NULL, 12, 1),
(1013, 102, 11, 'Giay', 'brands-sportswear-giay', NULL, 1, 1),
(1014, 102, 12, 'Quan ao', 'brands-sportswear-quan-ao', NULL, 2, 1),
(1015, 102, 13, 'Phu kien', 'brands-sportswear-phu-kien', NULL, 3, 1),
(1016, 102, NULL, 'Z.N.E.', 'brands-sportswear-zne', NULL, 4, 1),
(1017, 102, NULL, 'Farm', 'brands-sportswear-farm', NULL, 5, 1),
(1018, 102, NULL, 'Future Icons', 'brands-sportswear-future-icons', NULL, 6, 1),
(1019, 102, NULL, 'Graphic Tee', 'brands-sportswear-graphic-tee', NULL, 7, 1),
(1020, 102, NULL, 'Lightblaze', 'brands-sportswear-lightblaze', NULL, 8, 1),
(1021, 102, NULL, 'Adilette', 'brands-sportswear-adilette', NULL, 9, 1),
(1022, 102, NULL, 'Essentials', 'brands-sportswear-essentials', NULL, 10, 1),
(1023, 102, NULL, 'Grand Court', 'brands-sportswear-grand-court', NULL, 11, 1),
(1024, 103, NULL, 'About Terrex', 'brands-terrex-about', NULL, 1, 1),
(1025, 103, 11, 'Giay', 'brands-terrex-giay', NULL, 2, 1),
(1026, 103, 12, 'Quan ao', 'brands-terrex-quan-ao', NULL, 3, 1),
(1027, 103, 13, 'Phu kien', 'brands-terrex-phu-kien', NULL, 4, 1),
(1028, 104, NULL, 'Y-3', 'brands-collab-y-3', NULL, 1, 1),
(1029, 104, NULL, 'Edison Chen', 'brands-collab-edison-chen', NULL, 2, 1),
(1030, 104, NULL, 'Bad Bunny', 'brands-collab-bad-bunny', NULL, 3, 1),
(1031, 104, NULL, 'SPZL', 'brands-collab-spzl', NULL, 4, 1),
(1032, 104, NULL, 'Sporty & Rich', 'brands-collab-sporty-rich', NULL, 5, 1)
ON DUPLICATE KEY UPDATE
    bo_suu_tap_id = VALUES(bo_suu_tap_id),
    danhmuc_id = VALUES(danhmuc_id),
    ten_muc = VALUES(ten_muc),
    slug = VALUES(slug),
    url_tuy_chon = VALUES(url_tuy_chon),
    thu_tu = VALUES(thu_tu),
    kich_hoat = VALUES(kich_hoat);
INSERT INTO mausac (id, ten_mau, ma_mau, created_at, updated_at) VALUES
(1, 'Den', '#000000', NOW(), NOW()),
(2, 'Trang', '#FFFFFF', NOW(), NOW()),
(3, 'Xam', '#808080', NOW(), NOW()),
(4, 'Xanh duong', '#0000FF', NOW(), NOW()),
(5, 'Do', '#FF0000', NOW(), NOW()),
(6, 'Xanh la', '#008000', NOW(), NOW()),
(7, 'Vang', '#FFFF00', NOW(), NOW()),
(8, 'Cam', '#FFA500', NOW(), NOW()),
(9, 'Hong', '#FFC0CB', NOW(), NOW())
ON DUPLICATE KEY UPDATE
    ten_mau = VALUES(ten_mau),
    ma_mau = VALUES(ma_mau),
    updated_at = VALUES(updated_at);

INSERT INTO users (id, name, email, username, role, email_verified_at, password, remember_token, created_at, updated_at) VALUES
(1, 'Admin', 'admin@gmail.com', 'admin', 'admin', NOW(), '$2y$10$C/xYq3C2gANPryZWCvdWtOdLrPTpyceBOqka1GS/hDwMMnrkWZNGK', NULL, NOW(), NOW()),
(2, 'User', 'user@gmail.com', 'user', 'user', NOW(), '$2y$10$C/xYq3C2gANPryZWCvdWtOdLrPTpyceBOqka1GS/hDwMMnrkWZNGK', NULL, NOW(), NOW())
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    email = VALUES(email),
    username = VALUES(username),
    role = VALUES(role),
    email_verified_at = VALUES(email_verified_at),
    password = VALUES(password),
    remember_token = VALUES(remember_token),
    updated_at = VALUES(updated_at);

-- =========================================================
-- G. SUA TEN DANH MUC THE THAO BI LOI ENCODING
-- =========================================================
UPDATE danhmuc SET ten_danhmuc = 'Bóng đá' WHERE slug = 'the-thao-bong-da';
UPDATE danhmuc SET ten_danhmuc = 'Chạy' WHERE slug = 'the-thao-chay-bo';
UPDATE danhmuc SET ten_danhmuc = 'Tập luyện' WHERE slug = 'the-thao-tap-luyen';
UPDATE danhmuc SET ten_danhmuc = 'Bóng rổ' WHERE slug = 'the-thao-bong-ro';
UPDATE danhmuc SET ten_danhmuc = 'Quần vợt' WHERE slug = 'the-thao-quan-vot';
UPDATE danhmuc SET ten_danhmuc = 'Bơi lội' WHERE slug = 'the-thao-boi-loi';
UPDATE danhmuc SET ten_danhmuc = 'Đánh gôn' WHERE slug = 'the-thao-danh-gon';

INSERT INTO kichco (id, ten_kich_co, created_at, updated_at) VALUES
-- Size quần áo người lớn
(1, 'XS', NOW(), NOW()),
(2, 'S', NOW(), NOW()),
(3, 'M', NOW(), NOW()),
(4, 'L', NOW(), NOW()),
(5, 'XL', NOW(), NOW()),
(6, 'XXL', NOW(), NOW()),

-- Size giày người lớn (36 - 44)
(7, '36', NOW(), NOW()),
(8, '37', NOW(), NOW()),
(9, '38', NOW(), NOW()),
(10, '39', NOW(), NOW()),
(11, '40', NOW(), NOW()),
(12, '41', NOW(), NOW()),
(13, '42', NOW(), NOW()),
(14, '43', NOW(), NOW()),
(15, '44', NOW(), NOW()),

-- Size quần áo trẻ em (chiều cao)
(16, '80', NOW(), NOW()),
(17, '90', NOW(), NOW()),
(18, '100', NOW(), NOW()),
(19, '110', NOW(), NOW()),
(20, '120', NOW(), NOW()),

-- Size giày trẻ em (22 - 30)
(21, '22', NOW(), NOW()),
(22, '23', NOW(), NOW()),
(23, '24', NOW(), NOW()),
(24, '25', NOW(), NOW()),
(25, '26', NOW(), NOW()),
(26, '27', NOW(), NOW()),
(27, '28', NOW(), NOW()),
(28, '29', NOW(), NOW()),
(29, '30', NOW(), NOW());

INSERT INTO tinhtrang (id, ten_tinh_trang, created_at, updated_at) VALUES
(1, 'Còn hàng', NOW(), NOW()),
(2, 'Hết hàng', NOW(), NOW()),
(3, 'Sắp hết hàng', NOW(), NOW()),
(4, 'Ngừng kinh doanh', NOW(), NOW());

INSERT INTO danhmuc_banner 
(danhmuc_id, tieu_de, mo_ta, link, hinh_anh, thu_tu, kich_hoat, created_at, updated_at) 
VALUES

-- NAM (1-6)
(1, 'Nam banner 1', 'Phong cách thể thao', 'null', 'banner-nam1.jpg', 1, 1, NOW(), NOW()),
(1, 'Nam banner 2', 'Giày Adidas nam', 'null', 'banner-nam2.jpg', 2, 1, NOW(), NOW()),
(1, 'Nam banner 3', 'Street style', 'null', 'banner-nam3.jpg', 3, 1, NOW(), NOW()),
(1, 'Nam banner 4', 'Năng động', 'null', 'banner-nam4.jpg', 4, 1, NOW(), NOW()),
(1, 'Nam banner 5', 'Thể thao', 'null', 'banner-nam5.jpg', 5, 1, NOW(), NOW()),
(1, 'Nam banner 6', 'Xu hướng mới', 'null', 'banner-nam6.jpg', 6, 1, NOW(), NOW()),

-- NỮ (1-6)
(2, 'Nữ banner 1', 'Thời trang nữ', 'null', 'banner-nu1.jpg', 1, 1, NOW(), NOW()),
(2, 'Nữ banner 2', 'Phong cách nữ', 'null', 'banner-nu2.jpg', 2, 1, NOW(), NOW()),
(2, 'Nữ banner 3', 'Năng động', 'null', 'banner-nu3.jpg', 3, 1, NOW(), NOW()),
(2, 'Nữ banner 4', 'Thể thao', 'null', 'banner-nu4.jpg', 4, 1, NOW(), NOW()),
(2, 'Nữ banner 5', 'Trẻ trung', 'null', 'banner-nu5.jpg', 5, 1, NOW(), NOW()),
(2, 'Nữ banner 6', 'Hot trend', 'null', 'banner-nu6.jpg', 6, 1, NOW(), NOW());

INSERT INTO danhmuc_banner 
(danhmuc_id, tieu_de, mo_ta, link, hinh_anh, thu_tu, kich_hoat, created_at, updated_at) 
VALUES

-- NAM (mathang 1-6)
(1, 'Mặt hàng nam 1', 'Sản phẩm nam nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nam1.jpg', 8, 1, NOW(), NOW()),
(1, 'Mặt hàng nam 2', 'Sản phẩm nam nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nam2.jpg', 9, 1, NOW(), NOW()),
(1, 'Mặt hàng nam 3', 'Sản phẩm nam nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nam3.jpg', 10, 1, NOW(), NOW()),
(1, 'Mặt hàng nam 4', 'Sản phẩm nam nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nam4.jpg', 11, 1, NOW(), NOW()),
(1, 'Mặt hàng nam 5', 'Sản phẩm nam nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nam5.jpg', 12, 1, NOW(), NOW()),
(1, 'Mặt hàng nam 6', 'Sản phẩm nam nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nam6.jpg', 13, 1, NOW(), NOW()),

-- NỮ (mathang 1-6)
(2, 'Mặt hàng nữ 1', 'Sản phẩm nữ nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nu1.jpg', 8, 1, NOW(), NOW()),
(2, 'Mặt hàng nữ 2', 'Sản phẩm nữ nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nu2.jpg', 9, 1, NOW(), NOW()),
(2, 'Mặt hàng nữ 3', 'Sản phẩm nữ nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nu3.jpg', 10, 1, NOW(), NOW()),
(2, 'Mặt hàng nữ 4', 'Sản phẩm nữ nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nu4.jpg', 11, 1, NOW(), NOW()),
(2, 'Mặt hàng nữ 5', 'Sản phẩm nữ nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nu5.jpg', 12, 1, NOW(), NOW()),
(2, 'Mặt hàng nữ 6', 'Sản phẩm nữ nổi bật', NULL, 'img/banner/banner-sanpham/mathang-nu6.jpg', 13, 1, NOW(), NOW());

INSERT INTO bienthesanpham 
(id, sanpham_id, kichco_id, mausac_id, so_luong_ton, sku, created_at, updated_at) VALUES

-- Sản phẩm 1
(1, 1, 2, 1, 50, 'SP1-S-DEN', NOW(), NOW()),
(2, 1, 3, 2, 2, 'SP1-M-TRANG', NOW(), NOW()),


-- Sản phẩm 2
(3, 2, 3, 1, 40, 'SP2-M-DEN', NOW(), NOW()),
(4, 2, 4, 3, 25, 'SP2-L-XAM', NOW(), NOW()),

-- Sản phẩm 4
(5, 4, 2, 4, 20, 'SP4-S-XANH', NOW(), NOW()),
(6, 4, 3, 1, 15, 'SP4-M-DEN', NOW(), NOW());
 
(7, 4, 4, 2, 10, 'SP4-L-TRANG', NOW(), NOW());

INSERT INTO trang_thai_don_hang (ten_trang_thai, ma, mo_ta) VALUES
 ('Chờ xác nhận', 'pending', 'Đơn hàng mới tạo, chờ admin xác nhận'), 
 ('Đã xác nhận', 'confirmed', 'Đơn hàng đã được xác nhận'), 
 ('Đang giao', 'shipping', 'Đơn hàng đang được vận chuyển'), 
 ('Hoàn thành', 'completed', 'Đơn hàng đã giao thành công'),
  ('Đã hủy', 'cancelled', 'Đơn hàng bị hủy');