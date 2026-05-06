<?php

namespace App\Http\Controllers;

use App\Models\BienTheSanPham;
use App\Models\SanPham;
use App\Models\KichCo;
use App\Models\MauSac;
use Illuminate\Http\Request;

class BienTheSanPhamController extends Controller
{
    public function getDanhSach()
    {
        // Load quan hệ để tránh query N+1
        $bienthe = BienTheSanPham::with(['SanPham', 'KichCo', 'MauSac'])->paginate(15);
        
        // CẬP NHẬT VIEW: Thêm 'admin.' 
        return view('admin.bienthesanpham.danhsach', compact('bienthe'));
    }

    public function getThem()
    {
        $sanpham = SanPham::all();
        $kichco = KichCo::all();
        $mausac = MauSac::all();
        
        // CẬP NHẬT VIEW
        return view('admin.bienthesanpham.them', compact('sanpham', 'kichco', 'mausac'));
    }

    public function postThem(Request $request)
    {
        $request->validate([
            'sanpham_id' => 'required',
            'kichco_id' => 'required',
            'mausac_id' => 'required',
            'so_luong_ton' => 'required|integer|min:0',
        ]);

        try {
            $bt = new BienTheSanPham();
            $bt->sanpham_id = $request->sanpham_id;
            $bt->kichco_id = $request->kichco_id;
            $bt->mausac_id = $request->mausac_id;
            $bt->so_luong_ton = $request->so_luong_ton;
            $bt->sku = $request->sku;
            $bt->save();
            
            // CẬP NHẬT ROUTE: Thêm 'admin.'
            return redirect()->route('admin.bienthesanpham')->with('success', 'Nhập kho thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Biến thể này đã tồn tại! Vui lòng chọn sửa.');
        }
    }

    public function getSua($id)
    {
        $bienthe = BienTheSanPham::find($id);
        
        // CẬP NHẬT VIEW
        return view('admin.bienthesanpham.sua', compact('bienthe'));
    }

    public function postSua(Request $request, $id)
    {
        $request->validate(['so_luong_ton' => 'required|integer|min:0']);
        
        $bt = BienTheSanPham::find($id);
        $bt->so_luong_ton = $request->so_luong_ton;
        $bt->sku = $request->sku;
        $bt->save();

        // CẬP NHẬT ROUTE
        return redirect()->route('admin.bienthesanpham')->with('success', 'Cập nhật tồn kho thành công!');
    }
    
    public function getXoa($id)
    {
        BienTheSanPham::find($id)->delete();
        
        // CẬP NHẬT ROUTE
        return redirect()->route('admin.bienthesanpham')->with('success', 'Đã xóa biến thể!');
    }
}