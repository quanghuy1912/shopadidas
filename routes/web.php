<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Import Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DanhMucController;
use App\Http\Controllers\DanhMucBannerController;
use App\Http\Controllers\HangSanXuatController;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\KichCoController;
use App\Http\Controllers\MauSacController;
use App\Http\Controllers\BienTheSanPhamController;
use App\Http\Controllers\TinhTrangController;
use App\Http\Controllers\MaGiamGiaController;
use App\Http\Controllers\DonHangController;
use App\Http\Controllers\DonHangChiTietController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KhachHangController; // Controller cho Khách hàng
use App\Http\Controllers\ChuDeController;
use App\Http\Controllers\BaiVietController;
use App\Http\Controllers\BinhLuanBaiVietController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginPanelController;
use App\Http\Controllers\CartCouponController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Authentication Routes
Auth::routes();

// Google OAuth
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');
Route::post('/auth/panel/check-email', [LoginPanelController::class, 'checkEmail'])->name('auth.email-status');
Route::post('/auth/panel/submit-password', [LoginPanelController::class, 'submitPassword'])->name('auth.panel-submit');

// 2. FRONTEND (Public) - Không cần đăng nhập
Route::name('frontend.')->group(function () {
    Route::get('/', [HomeController::class, 'getHome'])->name('home');
    Route::get('/home', [HomeController::class, 'getHome'])->name('home');

    Route::get('/dathangdemo', [HomeController::class, 'getDatHangDemo'])->name('dathangdemo');

    // Trang sản phẩm
    Route::get('/san-pham', [HomeController::class, 'getSanPham'])->name('sanpham');
    Route::get('/san-pham/{tenloai_slug}', [HomeController::class, 'getSanPham'])->name('sanpham.phanloai');
    Route::get('/san-pham/{tenloai_slug}/{tensanpham_slug}', [HomeController::class, 'getSanPham_ChiTiet'])->name('sanpham.chitiet');

    // Tin tức
    Route::get('/bai-viet', [HomeController::class, 'getBaiViet'])->name('baiviet');
    Route::get('/bai-viet/{tenchude_slug}', [HomeController::class, 'getBaiViet'])->name('baiviet.chude');
    Route::get('/bai-viet/{tenchude_slug}/{tieude_slug}', [HomeController::class, 'getBaiViet_ChiTiet'])->name('baiviet.chitiet');
    Route::post('/binh-luan', [HomeController::class, 'postBinhLuan'])->name('baiviet.binhluan');

    // Trang giỏ hàng
    // Route thêm vào giỏ (POST) - Có xử lý số lượng
    Route::post('/gio-hang/them', [HomeController::class, 'postGioHang_Them'])->name('giohang.add');
    Route::post('/gio-hang/giam-gia', [CartCouponController::class, 'apply'])->name('giohang.giamgia');
    Route::get('/gio-hang/xoa-giam-gia', [CartCouponController::class, 'remove'])->name('giohang.xoagiamgia');
    Route::get('/gio-hang', [HomeController::class, 'getGioHang'])->name('giohang');
    Route::get('/gio-hang/them/{tensanpham_slug}', [HomeController::class, 'getGioHang_Them'])->name('giohang.them');
    Route::get('/gio-hang/xoa/{row_id}', [HomeController::class, 'getGioHang_Xoa'])->name('giohang.xoa');
    Route::get('/gio-hang/giam/{row_id}', [HomeController::class, 'getGioHang_Giam'])->name('giohang.giam');
    Route::get('/gio-hang/tang/{row_id}', [HomeController::class, 'getGioHang_Tang'])->name('giohang.tang');
    Route::post('/gio-hang/cap-nhat', [HomeController::class, 'postGioHang_CapNhat'])->name('giohang.capnhat');

    // Tuyển dụng
    Route::get('/tuyen-dung', [HomeController::class, 'getTuyenDung'])->name('tuyendung');

    // Liên hệ
    Route::get('/lien-he', [HomeController::class, 'getLienHe'])->name('lienhe');
});

// 3. Trang tài khoản khách hàng
Route::prefix('khach-hang')->name('user.')->middleware('auth')->group(function () {
    Route::get('/', [KhachHangController::class, 'getHome'])->name('home');
    Route::get('/home', [KhachHangController::class, 'getHome'])->name('home');

    // Đặt hàng (GET để xem form, POST để xử lý)
    Route::get('/dat-hang', [KhachHangController::class, 'getDatHang'])->name('dathang');
    Route::post('/dat-hang', [KhachHangController::class, 'postDatHang'])->name('dathang');
    Route::get('/dat-hang-thanh-cong', [KhachHangController::class, 'getDatHangThanhCong'])->name('dathangthanhcong');

    // Xem và cập nhật trạng thái đơn hàng
    Route::get('/don-hang', [KhachHangController::class, 'getDonHang'])->name('donhang');
    Route::get('/don-hang/{id}', [KhachHangController::class, 'getDonHangChiTiet'])->name('donhang.chitiet');
    Route::post('/don-hang/{id}', [KhachHangController::class, 'postDonHangChiTiet'])->name('donhang.chitiet');
    Route::post('/don-hang/{id}/huy', [KhachHangController::class, 'postHuyDonHang'])->name('donhang.huy');

    // Cập nhật thông tin tài khoản
    Route::get('/ho-so-ca-nhan', [KhachHangController::class, 'getHoSoCaNhan'])->name('hosocanhan');
    Route::post('/ho-so-ca-nhan', [KhachHangController::class, 'postHoSoCaNhan'])->name('hosocanhan');

    // Đăng xuất
    Route::post('/dang-xuat', [KhachHangController::class, 'postDangXuat'])->name('dangxuat');
});

// 4. ADMIN (Quản trị viên)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Trang chủ Admin
    Route::get('/', [AdminController::class, 'getHome'])->name('home');

    // --- A. QUẢN LÝ DANH MỤC ---
    Route::get('/danhmuc', [DanhMucController::class, 'getDanhSach'])->name('danhmuc');
    Route::get('/danhmuc/them', [DanhMucController::class, 'getThem'])->name('danhmuc.them');
    Route::post('/danhmuc/them', [DanhMucController::class, 'postThem'])->name('danhmuc.them');
    Route::get('/danhmuc/sua/{id}', [DanhMucController::class, 'getSua'])->name('danhmuc.sua');
    Route::post('/danhmuc/sua/{id}', [DanhMucController::class, 'postSua'])->name('danhmuc.sua');
    Route::get('/danhmuc/xoa/{id}', [DanhMucController::class, 'getXoa'])->name('danhmuc.xoa');
    Route::get('/danhmuc-banner', [DanhMucBannerController::class, 'getDanhSach'])->name('danhmuc-banner');
    Route::get('/danhmuc-banner/them', [DanhMucBannerController::class, 'getThem'])->name('danhmuc-banner.them');
    Route::post('/danhmuc-banner/them', [DanhMucBannerController::class, 'postThem'])->name('danhmuc-banner.them');
    Route::get('/danhmuc-banner/sua/{id}', [DanhMucBannerController::class, 'getSua'])->name('danhmuc-banner.sua');
    Route::post('/danhmuc-banner/sua/{id}', [DanhMucBannerController::class, 'postSua'])->name('danhmuc-banner.sua');
    Route::get('/danhmuc-banner/xoa/{id}', [DanhMucBannerController::class, 'getXoa'])->name('danhmuc-banner.xoa');

    // --- B. QUẢN LÝ HÃNG SẢN XUẤT ---
    Route::get('/hangsanxuat', [HangSanXuatController::class, 'getDanhSach'])->name('hangsanxuat');
    Route::get('/hangsanxuat/them', [HangSanXuatController::class, 'getThem'])->name('hangsanxuat.them');
    Route::post('/hangsanxuat/them', [HangSanXuatController::class, 'postThem'])->name('hangsanxuat.them');
    Route::get('/hangsanxuat/sua/{id}', [HangSanXuatController::class, 'getSua'])->name('hangsanxuat.sua');
    Route::post('/hangsanxuat/sua/{id}', [HangSanXuatController::class, 'postSua'])->name('hangsanxuat.sua');
    Route::get('/hangsanxuat/xoa/{id}', [HangSanXuatController::class, 'getXoa'])->name('hangsanxuat.xoa');

    // --- C. QUẢN LÝ SẢN PHẨM ---
    Route::get('/sanpham', [SanPhamController::class, 'getDanhSach'])->name('sanpham');
    Route::get('/sanpham/them', [SanPhamController::class, 'getThem'])->name('sanpham.them');
    Route::post('/sanpham/them', [SanPhamController::class, 'postThem'])->name('sanpham.them');
    Route::get('/sanpham/sua/{id}', [SanPhamController::class, 'getSua'])->name('sanpham.sua');
    Route::post('/sanpham/sua/{id}', [SanPhamController::class, 'postSua'])->name('sanpham.sua');
    Route::get('/sanpham/xoa/{id}', [SanPhamController::class, 'getXoa'])->name('sanpham.xoa');

    // Nhập/Xuất Excel
    Route::post('/sanpham/nhap', [SanPhamController::class, 'postNhap'])->name('sanpham.nhap');
    Route::get('/sanpham/xuat', [SanPhamController::class, 'getXuat'])->name('sanpham.xuat');

    // --- D. QUẢN LÝ THUỘC TÍNH (SIZE & MÀU) ---
    Route::get('/kichco', [KichCoController::class, 'getDanhSach'])->name('kichco');
    Route::get('/kichco/them', [KichCoController::class, 'getThem'])->name('kichco.them');
    Route::post('/kichco/them', [KichCoController::class, 'postThem'])->name('kichco.them');
    Route::get('/kichco/sua/{id}', [KichCoController::class, 'getSua'])->name('kichco.sua');
    Route::post('/kichco/sua/{id}', [KichCoController::class, 'postSua'])->name('kichco.sua');
    Route::get('/kichco/xoa/{id}', [KichCoController::class, 'getXoa'])->name('kichco.xoa');

    Route::get('/mausac', [MauSacController::class, 'getDanhSach'])->name('mausac');
    Route::get('/mausac/them', [MauSacController::class, 'getThem'])->name('mausac.them');
    Route::post('/mausac/them', [MauSacController::class, 'postThem'])->name('mausac.them');
    Route::get('/mausac/sua/{id}', [MauSacController::class, 'getSua'])->name('mausac.sua');
    Route::post('/mausac/sua/{id}', [MauSacController::class, 'postSua'])->name('mausac.sua');
    Route::get('/mausac/xoa/{id}', [MauSacController::class, 'getXoa'])->name('mausac.xoa');

    // --- E. QUẢN LÝ TỒN KHO ---
    Route::get('/bienthesanpham', [BienTheSanPhamController::class, 'getDanhSach'])->name('bienthesanpham');
    Route::get('/bienthesanpham/them', [BienTheSanPhamController::class, 'getThem'])->name('bienthesanpham.them');
    Route::post('/bienthesanpham/them', [BienTheSanPhamController::class, 'postThem'])->name('bienthesanpham.them');
    Route::get('/bienthesanpham/sua/{id}', [BienTheSanPhamController::class, 'getSua'])->name('bienthesanpham.sua');
    Route::post('/bienthesanpham/sua/{id}', [BienTheSanPhamController::class, 'postSua'])->name('bienthesanpham.sua');
    Route::get('/bienthesanpham/xoa/{id}', [BienTheSanPhamController::class, 'getXoa'])->name('bienthesanpham.xoa');

    // --- F. QUẢN LÝ TÌNH TRẠNG ---
    Route::get('/tinhtrang', [TinhTrangController::class, 'getDanhSach'])->name('tinhtrang');
    Route::get('/tinhtrang/them', [TinhTrangController::class, 'getThem'])->name('tinhtrang.them');
    Route::post('/tinhtrang/them', [TinhTrangController::class, 'postThem'])->name('tinhtrang.them');
    Route::get('/tinhtrang/sua/{id}', [TinhTrangController::class, 'getSua'])->name('tinhtrang.sua');
    Route::post('/tinhtrang/sua/{id}', [TinhTrangController::class, 'postSua'])->name('tinhtrang.sua');
    Route::get('/tinhtrang/xoa/{id}', [TinhTrangController::class, 'getXoa'])->name('tinhtrang.xoa');

    // --- G. QUẢN LÝ MÃ GIẢM GIÁ ---
    Route::get('/magiamgia', [MaGiamGiaController::class, 'getDanhSach'])->name('magiamgia');
    Route::get('/magiamgia/them', [MaGiamGiaController::class, 'getThem'])->name('magiamgia.them');
    Route::post('/magiamgia/them', [MaGiamGiaController::class, 'postThem'])->name('magiamgia.them');
    Route::get('/magiamgia/sua/{id}', [MaGiamGiaController::class, 'getSua'])->name('magiamgia.sua');
    Route::post('/magiamgia/sua/{id}', [MaGiamGiaController::class, 'postSua'])->name('magiamgia.sua');
    Route::get('/magiamgia/xoa/{id}', [MaGiamGiaController::class, 'getXoa'])->name('magiamgia.xoa');

    // --- H. QUẢN LÝ ĐƠN HÀNG ---
    Route::get('/donhang', [DonHangController::class, 'getDanhSach'])->name('donhang');
    Route::get('/donhang/sua/{id}', [DonHangController::class, 'getSua'])->name('donhang.sua');
    Route::post('/donhang/sua/{id}', [DonHangController::class, 'postSua'])->name('donhang.sua');
    Route::get('/donhang/xoa/{id}', [DonHangController::class, 'getXoa'])->name('donhang.xoa');

    // --- K. QUẢN LÝ USER ---
    Route::get('/user', [UserController::class, 'getDanhSach'])->name('user');
    Route::get('/user/them', [UserController::class, 'getThem'])->name('user.them');
    Route::post('/user/them', [UserController::class, 'postThem'])->name('user.them');
    Route::get('/user/sua/{id}', [UserController::class, 'getSua'])->name('user.sua');
    Route::post('/user/sua/{id}', [UserController::class, 'postSua'])->name('user.sua');
    Route::get('/user/xoa/{id}', [UserController::class, 'getXoa'])->name('user.xoa');

    // Quản lý Chủ đề
    Route::get('/chude', [ChuDeController::class, 'getDanhSach'])->name('chude');
    Route::get('/chude/them', [ChuDeController::class, 'getThem'])->name('chude.them');
    Route::post('/chude/them', [ChuDeController::class, 'postThem'])->name('chude.them');
    Route::get('/chude/sua/{id}', [ChuDeController::class, 'getSua'])->name('chude.sua');
    Route::post('/chude/sua/{id}', [ChuDeController::class, 'postSua'])->name('chude.sua');
    Route::get('/chude/xoa/{id}', [ChuDeController::class, 'getXoa'])->name('chude.xoa');

    // Quản lý Bài viết
    Route::get('/baiviet', [BaiVietController::class, 'getDanhSach'])->name('baiviet');
    Route::get('/baiviet/them', [BaiVietController::class, 'getThem'])->name('baiviet.them');
    Route::post('/baiviet/them', [BaiVietController::class, 'postThem'])->name('baiviet.them');
    Route::get('/baiviet/sua/{id}', [BaiVietController::class, 'getSua'])->name('baiviet.sua');
    Route::post('/baiviet/sua/{id}', [BaiVietController::class, 'postSua'])->name('baiviet.sua');
    Route::get('/baiviet/xoa/{id}', [BaiVietController::class, 'getXoa'])->name('baiviet.xoa');
    Route::get('/baiviet/kiemduyet/{id}', [BaiVietController::class, 'getKiemDuyet'])->name('baiviet.kiemduyet');
    Route::get('/baiviet/kichhoat/{id}', [BaiVietController::class, 'getKichHoat'])->name('baiviet.kichhoat');

    // Quản lý Bình luận bài viết
    Route::get('/binhluanbaiviet', [BinhLuanBaiVietController::class, 'getDanhSach'])->name('binhluanbaiviet');
    Route::get('/binhluanbaiviet/them', [BinhLuanBaiVietController::class, 'getThem'])->name('binhluanbaiviet.them');
    Route::post('/binhluanbaiviet/them', [BinhLuanBaiVietController::class, 'postThem'])->name('binhluanbaiviet.them');
    Route::get('/binhluanbaiviet/sua/{id}', [BinhLuanBaiVietController::class, 'getSua'])->name('binhluanbaiviet.sua');
    Route::post('/binhluanbaiviet/sua/{id}', [BinhLuanBaiVietController::class, 'postSua'])->name('binhluanbaiviet.sua');
    Route::get('/binhluanbaiviet/xoa/{id}', [BinhLuanBaiVietController::class, 'getXoa'])->name('binhluanbaiviet.xoa');
    Route::get('/binhluanbaiviet/kiemduyet/{id}', [BinhLuanBaiVietController::class, 'getKiemDuyet'])->name('binhluanbaiviet.kiemduyet');
    Route::get('/binhluanbaiviet/kichhoat/{id}', [BinhLuanBaiVietController::class, 'getKichHoat'])->name('binhluanbaiviet.kichhoat');
}); // KẾT THÚC NHÓM ADMIN
