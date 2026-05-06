<?php

namespace App\Http\Controllers;

use App\Models\HangSanXuat;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Xử lý chuỗi
use Illuminate\Support\Facades\Storage; // Quản lý file

class HangSanXuatController extends Controller
{
    public function getDanhSach()
    {
        $hangsanxuat = HangSanXuat::all();
        // CẬP NHẬT VIEW: Trỏ vào thư mục admin
        return view('admin.hangsanxuat.danhsach', compact('hangsanxuat'));
    }

    public function getThem()
    {
        // CẬP NHẬT VIEW
        return view('admin.hangsanxuat.them');
    }

    public function postThem(Request $request)
    {
        $request->validate([
            'ten_hang' => ['required', 'string', 'max:191', 'unique:hangsanxuat'],
            'hinhanh' => ['nullable', 'image', 'max:2048'] // Tối đa 2MB
        ]);

        $path = '';
        // Xử lý upload ảnh
        if ($request->hasFile('hinhanh')) {
            $file = $request->file('hinhanh');
            $extension = $file->extension();
            $filename = Str::slug($request->ten_hang, '-') . '.' . $extension;
            
            // Lưu vào: storage/app/public/uploads/hang-san-xuat
            $path = Storage::putFileAs('uploads/hang-san-xuat', $file, $filename);
        }

        $orm = new HangSanXuat();
        $orm->ten_hang = $request->ten_hang;
        $orm->slug = Str::slug($request->ten_hang, '-');
        if (!empty($path)) $orm->hinh_anh = $path;
        $orm->save();

        // CẬP NHẬT ROUTE: Thêm tiền tố 'admin.'
        return redirect()->route('admin.hangsanxuat')->with('success', 'Thêm hãng thành công!');
    }

    public function getSua($id)
    {
        $hangsanxuat = HangSanXuat::find($id);
        // CẬP NHẬT VIEW
        return view('admin.hangsanxuat.sua', compact('hangsanxuat'));
    }

    public function postSua(Request $request, $id)
    {
        $request->validate([
            'ten_hang' => ['required', 'string', 'max:191', 'unique:hangsanxuat,ten_hang,' . $id],
            'hinhanh' => ['nullable', 'image', 'max:2048']
        ]);

        $orm = HangSanXuat::find($id);
        $path = '';

        // Upload hình ảnh mới
        if ($request->hasFile('hinhanh')) {
            // 1. Xóa file cũ nếu có
            if (!empty($orm->hinh_anh)) Storage::delete($orm->hinh_anh);

            // 2. Upload file mới
            $file = $request->file('hinhanh');
            $extension = $file->extension();
            $filename = Str::slug($request->ten_hang, '-') . '.' . $extension;
            $path = Storage::putFileAs('uploads/hang-san-xuat', $file, $filename);
        }

        $orm->ten_hang = $request->ten_hang;
        $orm->slug = Str::slug($request->ten_hang, '-');
        
        // Chỉ cập nhật nếu có ảnh mới
        if (!empty($path)) $orm->hinh_anh = $path; 
        
        $orm->save();

        // CẬP NHẬT ROUTE
        return redirect()->route('admin.hangsanxuat')->with('success', 'Đã cập nhật hãng sản xuất!');
    } // <--- Đã thêm dấu đóng ngoặc này

    public function getXoa($id)
    {
        $orm = HangSanXuat::find($id);
        
        // Xóa hình ảnh khi xóa dữ liệu
        if (!empty($orm->hinh_anh)) Storage::delete($orm->hinh_anh);
        
        $orm->delete();
        
        // CẬP NHẬT ROUTE
        return redirect()->route('admin.hangsanxuat')->with('success', 'Đã xóa hãng sản xuất!');
    }
}