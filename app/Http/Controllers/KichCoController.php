<?php

namespace App\Http\Controllers;

use App\Models\KichCo;
use Illuminate\Http\Request;

class KichCoController extends Controller
{
    public function getDanhSach()
    {
        $kichco = KichCo::all();
        return view('admin.kichco.danhsach', compact('kichco'));
    }

    public function getThem()
    {
        return view('admin.kichco.them');
    }

    public function postThem(Request $request)
    {
        $request->validate(['ten_kich_co' => 'required|unique:kichco|max:50']);

        $orm = new KichCo();
        $orm->ten_kich_co = $request->ten_kich_co;
        $orm->save();

        return redirect()->route('admin.kichco')->with('success', 'Đã thêm kích cỡ!');
    }

    public function getSua($id)
    {
        $kichco = KichCo::find($id);
        return view('admin.kichco.sua', compact('kichco'));
    }

    public function postSua(Request $request, $id)
    {
        $request->validate(['ten_kich_co' => 'required|max:50']);
        
        $orm = KichCo::find($id);
        $orm->ten_kich_co = $request->ten_kich_co;
        $orm->save();

        return redirect()->route('admin.kichco')->with('success', 'Đã cập nhật kích cỡ!');
    }

    public function getXoa($id)
    {
        KichCo::find($id)->delete();
        return redirect()->route('admin.kichco')->with('success', 'Đã xóa kích cỡ!');
    }
}