<?php

namespace App\Http\Controllers;

use App\Models\MaGiamGia;
use Illuminate\Http\Request;

class MaGiamGiaController extends Controller
{
    // 1. Danh sách
    public function getDanhSach()
    {
        $magiamgia = MaGiamGia::all();
        return view('admin.magiamgia.danhsach', compact('magiamgia'));
    }

    // 2. Thêm mới - Form
    public function getThem()
    {
        return view('admin.magiamgia.them');
    }

    // 3. Thêm mới - Xử lý
    public function postThem(Request $request)
    {
        $request->validate([
            'ma_code' => 'required|unique:magiamgia|max:50',
            'gia_tri_giam' => 'required|numeric|min:0',
            // Thêm validate cho số lượng và ngày hết hạn nếu có
            'so_luong_cho_phep' => 'nullable|integer|min:1',
            'ngay_ket_thuc' => 'nullable|date',
        ]);

        $orm = new MaGiamGia();
        $orm->ma_code = $request->ma_code;
        $orm->gia_tri_giam = $request->gia_tri_giam;
        $orm->so_luong_cho_phep = $request->so_luong_cho_phep ?? 0; // Mặc định 0 nếu không nhập
        $orm->ngay_ket_thuc = $request->ngay_ket_thuc;
        $orm->save();

        return redirect()->route('admin.magiamgia')->with('success', 'Đã tạo mã giảm giá!');
    }

    // 4. Sửa - Form (HÀM BẠN ĐANG THIẾU)
    public function getSua($id)
    {
        $magiamgia = MaGiamGia::find($id);
        return view('admin.magiamgia.sua', compact('magiamgia'));
    }

    public function postSua(Request $request, $id)
    {
        // 1. Validate dữ liệu
        // Lưu ý: Bỏ 'ma_code' ra khỏi validate vì ta không sửa nó
        $request->validate([
            'gia_tri_giam' => 'required|numeric|min:0',
            'so_luong_cho_phep' => 'nullable|integer|min:1',
            'ngay_ket_thuc' => 'nullable|date',
        ]);

        // 2. Tìm đối tượng cần sửa
        $orm = MaGiamGia::find($id);
        
        // Kiểm tra nếu không tìm thấy ID (tránh lỗi crash trang)
        if(!$orm) {
            return redirect()->route('admin.magiamgia')->with('error', 'Không tìm thấy mã giảm giá!');
        }

        // 3. Gán dữ liệu mới (KHÔNG gán lại ma_code)
        // $orm->ma_code = $request->ma_code;  <-- XÓA DÒNG NÀY ĐI
        $orm->gia_tri_giam = $request->gia_tri_giam;
        $orm->so_luong_cho_phep = $request->so_luong_cho_phep ?? 0;
        $orm->ngay_ket_thuc = $request->ngay_ket_thuc;
        
        // 4. Lưu
        $orm->save();

        return redirect()->route('admin.magiamgia')->with('success', 'Đã cập nhật mã giảm giá!');
    }

    // 6. Xóa
    public function getXoa($id)
    {
        MaGiamGia::find($id)->delete();
        return redirect()->route('admin.magiamgia')->with('success', 'Đã xóa mã giảm giá!');
    }
}