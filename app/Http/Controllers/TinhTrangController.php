<?php

namespace App\Http\Controllers;

use App\Models\TinhTrang;
use Illuminate\Http\Request;

class TinhTrangController extends Controller
{
    // 1. Danh sách
    public function getDanhSach()
    {
        $tinhtrang = TinhTrang::all();
        return view('admin.tinhtrang.danhsach', compact('tinhtrang'));
    }

    // 2. Form Thêm
    public function getThem()
    {
        return view('admin.tinhtrang.them');
    }

    // 3. Xử lý Thêm
    public function postThem(Request $request)
    {
        $request->validate([
            'ten_tinh_trang' => 'required|unique:tinhtrang|max:255',
        ]);

        $orm = new TinhTrang();
        $orm->ten_tinh_trang = $request->ten_tinh_trang;
        $orm->save();

        return redirect()->route('admin.tinhtrang')->with('success', 'Đã thêm tình trạng mới!');
    }

    // 4. Form Sửa
    public function getSua($id)
    {
        $tinhtrang = TinhTrang::find($id);
        return view('admin.tinhtrang.sua', compact('tinhtrang'));
    }

    // 5. Xử lý Sửa
    public function postSua(Request $request, $id)
    {
        $request->validate([
            'ten_tinh_trang' => 'required|max:255',
        ]);

        $orm = TinhTrang::find($id);
        $orm->ten_tinh_trang = $request->ten_tinh_trang;
        $orm->save();

        return redirect()->route('admin.tinhtrang')->with('success', 'Đã cập nhật tình trạng!');
    }

    // 6. Xóa
    public function getXoa($id)
    {
        // Lưu ý: Nên kiểm tra xem có đơn hàng nào đang dùng tình trạng này không trước khi xóa
        // Nếu có thì không cho xóa để tránh lỗi dữ liệu
        try {
            TinhTrang::find($id)->delete();
            return redirect()->route('admin.tinhtrang')->with('success', 'Đã xóa tình trạng!');
        } catch (\Exception $e) {
            return redirect()->route('admin.tinhtrang')->with('error', 'Không thể xóa tình trạng này vì đã có đơn hàng sử dụng!');
        }
    }
}