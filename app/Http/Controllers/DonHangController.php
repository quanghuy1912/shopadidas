<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\TrangThaiDonHang;
use App\Models\DonHang_ChiTiet;
use Illuminate\Http\Request;
use App\Models\BienTheSanPham;

class DonHangController extends Controller
{
    // 1. Danh sách đơn hàng
    public function getDanhSach()
    {
        $donhang = DonHang::with([
            'User',
            'TrangThaiDonHang',
            'DonHang_ChiTiet.BienTheSanPham.SanPham',
            'DonHang_ChiTiet.BienTheSanPham.KichCo',
            'DonHang_ChiTiet.BienTheSanPham.MauSac'
        ])
        ->orderBy('created_at', 'desc')
        ->paginate(20);

        return view('admin.donhang.danhsach', compact('donhang'));
    }

    // 2. Form sửa
    public function getSua($id)
    {
        $donhang = DonHang::find($id);
        $tinhtrang = TrangThaiDonHang::all();

        return view('admin.donhang.sua', compact('donhang', 'tinhtrang'));
    }

    // 3. Xử lý sửa – chỉ cần xử lý khi chuyển sang ĐÃ HỦY
    public function postSua(Request $request, $id)
{
    $request->validate([
        'tinhtrangdonhang_id' => ['required'],
        'dien_thoai_giao_hang' => ['required', 'string', 'max:20'],
        'dia_chi_giao_hang' => ['required', 'string', 'max:191'],
    ]);

    $donhang = DonHang::with('DonHang_ChiTiet.BienTheSanPham')->find($id);

    $old_status = $donhang->tinhtrangdonhang_id;  // Lấy trước khi thay đổi
    $new_status = $request->tinhtrangdonhang_id;

    // Cập nhật thông tin đơn hàng
    $donhang->tinhtrangdonhang_id = $new_status;
    $donhang->dien_thoai_giao_hang = $request->dien_thoai_giao_hang;
    $donhang->dia_chi_giao_hang = $request->dia_chi_giao_hang;
    $donhang->save();

    // Nếu chuyển sang ĐÃ HỦY từ trạng thái khác (giả sử id=5 là hủy)
    if ($old_status != 5 && $new_status == 5) {
        foreach ($donhang->DonHang_ChiTiet as $ct) {
            if ($ct->BienTheSanPham && $ct->so_luong_ban > 0) {
                $ct->BienTheSanPham->increment('so_luong_ton', $ct->so_luong_ban);
            }
        }
    }

    return redirect()->route('admin.donhang')
        ->with('success', 'Đã cập nhật đơn hàng và tồn kho nếu cần!');
}


    // 4. Xóa đơn hàng
    public function getXoa($id)
    {
        $donhang = DonHang::with('DonHang_ChiTiet.BienTheSanPham')->find($id);

        // Chỉ được xoá khi trạng thái = 1 (Chờ xác nhận)
        if ($donhang->tinhtrangdonhang_id != 1) {
            return redirect()->route('admin.donhang')
                ->with('error', 'Chỉ có thể xóa đơn hàng ở trạng thái Chờ xác nhận!');
        }

        // Hoàn kho trước khi xóa
        foreach ($donhang->DonHang_ChiTiet as $ct) {
            if ($ct->BienTheSanPham) {
                $ct->BienTheSanPham->increment('so_luong_ton', $ct->so_luong_ban);
            }
        }

        DonHang_ChiTiet::where('donhang_id', $id)->delete();
        $donhang->delete();

        return redirect()->route('admin.donhang')
            ->with('success', 'Đã xóa đơn hàng và hoàn kho thành công!');
    }
}
