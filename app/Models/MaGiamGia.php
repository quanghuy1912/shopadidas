<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaGiamGia extends Model
{
    protected $table = 'magiamgia';

    protected $fillable = [
        'ma_code',
        'gia_tri_giam',
        'so_luong_cho_phep', // Quan trọng
        'so_luong_da_dung',
        'ngay_ket_thuc',     // Quan trọng
        'is_active',
    ];
    // 1. Danh sách
    public function getDanhSach()
    {
        $magiamgia = MaGiamGia::all();
        return view('admin.magiamgia.danhsach', compact('magiamgia'));
    }

    // 2. Thêm mới
    public function getThem()
    {
        return view('admin.magiamgia.them');
    }

    public function postThem(Request $request)
    {
        $request->validate([
            'ma_code' => ['required', 'string', 'max:50', 'unique:magiamgia'],
            'gia_tri_giam' => ['required', 'numeric', 'min:0'],
            // Kiểm tra thêm các trường này
            'so_luong_cho_phep' => ['nullable', 'numeric', 'min:1'], 
            'ngay_ket_thuc' => ['nullable', 'date', 'after:today'],
        ]);

        $orm = new MaGiamGia();
        $orm->ma_code = $request->ma_code;
        $orm->gia_tri_giam = $request->gia_tri_giam;
        // Lưu số lượng (mặc định 0 nếu không nhập)
        $orm->so_luong_cho_phep = $request->so_luong_cho_phep ?? 0; 
        $orm->ngay_ket_thuc = $request->ngay_ket_thuc;
        $orm->save();

        return redirect()->route('admin.magiamgia')->with('success', 'Đã tạo mã giảm giá!');
    }

    // 3. Sửa (Chức năng bạn muốn thêm)
    public function getSua($id)
    {
        $magiamgia = MaGiamGia::find($id);
        return view('admin.magiamgia.sua', compact('magiamgia'));
    }

    public function postSua(Request $request, $id)
    {
        $request->validate([
            'ma_code' => ['required', 'string', 'max:50', 'unique:magiamgia,ma_code,' . $id],
            'gia_tri_giam' => ['required', 'numeric', 'min:0'],
            'so_luong_cho_phep' => ['nullable', 'numeric', 'min:1'],
            'ngay_ket_thuc' => ['nullable', 'date'], // Khi sửa không bắt buộc after:today để tránh lỗi nếu ngày cũ
        ]);

        $orm = MaGiamGia::find($id);
        $orm->ma_code = $request->ma_code;
        $orm->gia_tri_giam = $request->gia_tri_giam;
        $orm->so_luong_cho_phep = $request->so_luong_cho_phep ?? 0;
        $orm->ngay_ket_thuc = $request->ngay_ket_thuc;
        $orm->save();

        return redirect()->route('admin.magiamgia')->with('success', 'Đã cập nhật mã giảm giá!');
    }

    // 4. Xóa
    public function getXoa($id)
    {
        MaGiamGia::find($id)->delete();
        return redirect()->route('admin.magiamgia')->with('success', 'Đã xóa mã giảm giá!');
    }
    public function DonHang(): HasMany
    {
        return $this->hasMany(DonHang::class, 'magiamgia_id', 'id');
    }
}