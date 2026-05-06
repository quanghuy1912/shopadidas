<?php

namespace App\Http\Controllers;

use App\Models\DonHang_ChiTiet;
use App\Models\DonHang;
use App\Models\BienTheSanPham;
use Illuminate\Http\Request;

class DonHangChiTietController extends Controller
{
    // 1. Danh sách (Liệt kê tất cả sản phẩm đã bán trong toàn hệ thống)
    public function getDanhSach()
    {
        // Kèm thông tin Đơn hàng và Biến thể sản phẩm để hiển thị tên
        $donhang_chitiet = DonHang_ChiTiet::with(['DonHang', 'BienTheSanPham.SanPham', 'BienTheSanPham.KichCo', 'BienTheSanPham.MauSac'])
                            ->orderBy('created_at', 'desc')
                            ->paginate(20);
                            
        return view('donhang_chitiet.danhsach', compact('donhang_chitiet'));
    }

   
   

    // 2. Form Sửa (Ví dụ: Khách muốn đổi số lượng hoặc đổi Size sau khi đã đặt)
    public function getSua($id)
    {
        $chitiet = DonHang_ChiTiet::find($id);
        // Lấy danh sách biến thể để nếu cần thì đổi sản phẩm khác
        $bienthe = BienTheSanPham::with(['SanPham', 'KichCo', 'MauSac'])->get(); 
        
        return view('donhang_chitiet.sua', compact('chitiet', 'bienthe'));
    }

    // 3. Xử lý Sửa
    public function postSua(Request $request, $id)
    {
        $request->validate([
            'so_luong_ban' => 'required|integer|min:1',
            'don_gia_ban' => 'required|numeric|min:0'
        ]);

        $orm = DonHang_ChiTiet::find($id);
        $orm->so_luong_ban = $request->so_luong_ban;
        $orm->don_gia_ban = $request->don_gia_ban;
        // Nếu đổi sản phẩm khác thì cập nhật bienthesanpham_id
        // $orm->bienthesanpham_id = $request->bienthesanpham_id; 
        $orm->save();

        // Lưu ý nâng cao: Khi sửa số lượng ở đây, bạn nên cập nhật lại Tổng tiền (total_amount) bên bảng donhang
        // và cập nhật lại Tồn kho bên bảng bienthesanpham. 
        // Code dưới đây chưa bao gồm logic phức tạp đó để giữ sự đơn giản.

        return redirect()->route('donhang_chitiet')->with('success', 'Đã cập nhật chi tiết đơn hàng!');
    }

    // 4. Xóa (Xóa một dòng sản phẩm khỏi đơn hàng)
    public function getXoa($id)
    {
        $orm = DonHang_ChiTiet::find($id);
        $orm->delete();
        
        // Tương tự: Nên cập nhật lại tổng tiền đơn hàng sau khi xóa

        return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi đơn hàng!');
    }
}