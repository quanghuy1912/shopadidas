<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DonHang;
use App\Models\DonHang_ChiTiet;
use App\Models\BienTheSanPham; // Nhớ import model này
use App\Mail\DatHangThanhCongEmail;
use Illuminate\Support\Facades\Mail;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Str;
use Illuminate\Support\Facades\DB; // Import DB để dùng Transaction (nếu cần)

class KhachHangController extends Controller
{
    // 1. Trang chủ khách hàng
    public function getHome()
    {
        return redirect()->route('user.hosocanhan');
    }

    // 2. Xem danh sách đơn hàng của tôi
    public function getDonHang()
    {
        $donhang = DonHang::where('user_id', Auth::user()->id)
                          ->with('TrangThaiDonHang')
                          ->orderBy('created_at', 'desc')
                          ->get();
        return view('user.donhang', compact('donhang'));
    }

    // 3. Xem chi tiết đơn hàng
    public function getDonHangChiTiet($id)
    {
        $donhang = DonHang::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->with([
                'TrangThaiDonHang',
                'DonHang_ChiTiet.BienTheSanPham.SanPham',
                'DonHang_ChiTiet.BienTheSanPham.KichCo',
                'DonHang_ChiTiet.BienTheSanPham.MauSac'
            ])
            ->firstOrFail();

        return view('user.donhang_chitiet', compact('donhang'));
    }

    public function postHuyDonHang(Request $request, $id)
    {
        $donhang = DonHang::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->with('DonHang_ChiTiet.BienTheSanPham')
            ->firstOrFail();

        if ($donhang->tinhtrangdonhang_id != 1) {
            return redirect()->route('user.donhang')
                ->with('error', 'Đơn hàng chỉ có thể hủy khi đang ở trạng thái Chờ xác nhận.');
        }

        DB::beginTransaction();
        try {
            $donhang->tinhtrangdonhang_id = 5; // Đã hủy
            $donhang->save();

            foreach ($donhang->DonHang_ChiTiet as $ct) {
                if ($ct->BienTheSanPham && $ct->so_luong_ban > 0) {
                    $ct->BienTheSanPham->increment('so_luong_ton', $ct->so_luong_ban);
                }
            }

            DB::commit();
            return redirect()->route('user.donhang')
                ->with('success', 'Đơn hàng đã được hủy thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('user.donhang')
                ->with('error', 'Hủy đơn hàng thất bại. Vui lòng thử lại.');
        }
    }

    // 4. Trang Đặt hàng
    public function getDatHang()
    {
        if (Cart::count() <= 0) {
            return redirect()->route('frontend.sanpham');
        }
        return view('user.dathang');
    }

    // --- [HÀM ĐÃ ĐƯỢC SỬA CHỮA & TỐI ƯU] ---
    public function postDatHang(Request $request)
    {
        // 1. Validate dữ liệu người nhận
        $request->validate([
            'dien_thoai_giao_hang' => ['required', 'string', 'max:20'],
            'dia_chi_giao_hang' => ['required', 'string', 'max:255'],
        ]);

        // Bắt đầu Transaction để đảm bảo an toàn dữ liệu (Nếu lỗi thì rollback lại hết)
        DB::beginTransaction();

        try {
            // 2. Tạo Đơn hàng
            $donhang = new DonHang();
            $donhang->user_id = Auth::user()->id;
            $donhang->tinhtrangdonhang_id = 1; // Mới đặt
            $donhang->dien_thoai_giao_hang = $request->dien_thoai_giao_hang;
            $donhang->dia_chi_giao_hang = $request->dia_chi_giao_hang;
            $donhang->save();

            // 3. Duyệt qua giỏ hàng để lưu chi tiết & Kiểm tra tồn kho
            foreach (Cart::content() as $item) {
                // Tìm biến thể sản phẩm trong DB
                $bienthe = BienTheSanPham::find($item->id); // item->id lúc này PHẢI là ID của biến thể

                // CHECK 1: Sản phẩm không tồn tại (đã bị xóa) -> Báo lỗi, Rollback
                if (!$bienthe) {
                    DB::rollBack(); // Hủy đơn hàng vừa tạo
                    return redirect()->route('frontend.giohang')
                        ->with('error', 'Lỗi: Sản phẩm "' . $item->name . '" không còn tồn tại trên hệ thống. Vui lòng xóa khỏi giỏ hàng.');
                }

                // CHECK 2: Không đủ hàng trong kho -> Báo lỗi, Rollback
                if ($item->qty > $bienthe->so_luong_ton) {
                    DB::rollBack(); // Hủy đơn hàng vừa tạo
                    return redirect()->route('frontend.giohang')
                        ->with('error', 'Lỗi: Sản phẩm "' . $item->name . '" chỉ còn ' . $bienthe->so_luong_ton . ' cái. Vui lòng cập nhật lại số lượng.');
                }

                // Nếu OK -> Lưu chi tiết
                $chitiet = new DonHang_ChiTiet();
                $chitiet->donhang_id = $donhang->id;
                $chitiet->bienthesanpham_id = $item->id;
                $chitiet->so_luong_ban = $item->qty;
                $chitiet->don_gia_ban = $item->price;
                $chitiet->save();

                // 4. Trừ tồn kho
                $bienthe->decrement('so_luong_ton', $item->qty);
            }

            // Mọi thứ OK -> Commit vào Database
            DB::commit();

            // 5. Gửi Email
            try {
                Mail::to(Auth::user()->email)->send(new DatHangThanhCongEmail($donhang));
            } catch (\Exception $e) {
                // Ghi log lỗi email nhưng không chặn đơn hàng
            }

            // 6. Xóa giỏ hàng
            Cart::destroy();
            session()->forget('coupon');

            return redirect()->route('user.dathangthanhcong');

        } catch (\Exception $e) {
            // Nếu có lỗi hệ thống bất ngờ -> Rollback toàn bộ
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi xử lý đơn hàng: ' . $e->getMessage());
        }
    }

    public function getDatHangThanhCong()
    {
        return view('user.dathangthanhcong');
    }

    // 5. Hồ sơ cá nhân
    public function getHoSoCaNhan()
    {
        return view('user.home');
    }

    public function postHoSoCaNhan(Request $request)
    {
        $id = Auth::user()->id;

        $password = $request->filled('password')
            ? trim((string) $request->input('password'))
            : null;
        $passwordConfirmation = $request->filled('password_confirmation')
            ? trim((string) $request->input('password_confirmation'))
            : null;

        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => trim((string) $request->input('email')),
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ]);
        
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
            'password' => ['nullable', 'confirmed', 'min:4'],
        ]);

        $user = User::find($id);
        $user->name = $request->name;

        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('user.hosocanhan')->with('success', 'Cập nhật thông tin thành công!');
    }
    public function postDangXuat(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('frontend.home')->with('success', 'Dang xuat thanh cong!');
    }
}
