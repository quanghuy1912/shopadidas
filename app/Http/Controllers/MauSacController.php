<?php

namespace App\Http\Controllers;

use App\Models\MauSac;
use Illuminate\Http\Request;

class MauSacController extends Controller
{
    public function getDanhSach()
    {
        $mausac = MauSac::all();
        return view('admin.mausac.danhsach', compact('mausac'));
    }

    public function getThem()
    {
        return view('admin.mausac.them');
    }

    public function postThem(Request $request)
    {
        $request->validate(['ten_mau' => 'required|unique:mausac|max:50']);

        $orm = new MauSac();
        $orm->ten_mau = $request->ten_mau;
        $orm->ma_mau = $request->ma_mau; // Mã màu Hex
        $orm->save();

        return redirect()->route('admin.mausac')->with('success', 'Đã thêm màu sắc!');
    }

    public function getSua($id)
    {
        $mausac = MauSac::find($id);
        return view('admin.mausac.sua', compact('mausac'));
    }

    public function postSua(Request $request, $id)
    {
        $request->validate(['ten_mau' => 'required|max:50']);
        
        $orm = MauSac::find($id);
        $orm->ten_mau = $request->ten_mau;
        $orm->ma_mau = $request->ma_mau;
        $orm->save();

        return redirect()->route('admin.mausac')->with('success', 'Đã cập nhật màu sắc!');
    }

    public function getXoa($id)
    {
        MauSac::find($id)->delete();
        return redirect()->route('admin.mausac')->with('success', 'Đã xóa màu sắc!');
    }
}