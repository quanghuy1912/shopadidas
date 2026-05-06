<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Models\DanhMuc;
use App\Models\HangSanXuat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Imports\SanPhamImport;
use App\Exports\SanPhamExport;
use Maatwebsite\Excel\Facades\Excel;

class SanPhamController extends Controller
{
    // 1. Danh sách
    public function getDanhSach(Request $request)
    {
        $selectedParentId = $request->integer('parent_id') ?: null;
        $selectedChildId = $request->integer('child_id') ?: null;
        $selectedGrandchildId = $request->integer('grandchild_id') ?: null;

        $danhmuc = DanhMuc::orderBy('id')->get();
        $sanphamQuery = SanPham::with(['DanhMuc', 'HangSanXuat']);
        $targetCategoryId = $selectedGrandchildId ?? $selectedChildId ?? $selectedParentId;

        if ($targetCategoryId !== null) {
            $sanphamQuery->whereIn('danhmuc_id', $this->collectCategoryIds($danhmuc, $targetCategoryId));
        }

        $sanpham = $sanphamQuery->paginate(10)->withQueryString();
        // CẬP NHẬT VIEW: Thêm 'admin.'
        return view('admin.sanpham.danhsach', compact(
            'sanpham',
            'danhmuc',
            'selectedParentId',
            'selectedChildId',
            'selectedGrandchildId'
        ));
    }

    // 2. Form Thêm
    public function getThem()
    {
        $danhmuc = DanhMuc::all();
        $hangsanxuat = HangSanXuat::all();
        // CẬP NHẬT VIEW
        return view('admin.sanpham.them', compact('danhmuc', 'hangsanxuat'));
    }

    // 3. Xử lý Thêm
    public function postThem(Request $request)
    {
        $request->validate([
            'ten_san_pham' => ['required', 'max:255', 'unique:sanpham'],
            'don_gia' => ['required', 'numeric', 'min:0'],
            'danhmuc_id' => ['required'],
            'hangsanxuat_id' => ['required'],
            'hinhanh' => ['nullable', 'image', 'max:2048'],
        ]);

        $path = '';
        
        // XỬ LÝ UPLOAD HÌNH ẢNH
        if ($request->hasFile('hinhanh')) {
            $dm = DanhMuc::find($request->danhmuc_id);
            $folderName = 'uploads/' . $dm->slug;

            if (!Storage::exists($folderName)) {
                Storage::makeDirectory($folderName);
            }

            $file = $request->file('hinhanh');
            $extension = $file->extension();
            $filename = Str::slug($request->ten_san_pham, '-') . '.' . $extension;
            $path = Storage::putFileAs($folderName, $file, $filename);
        }

        $sp = new SanPham();
        $sp->danhmuc_id = $request->danhmuc_id;
        $sp->hangsanxuat_id = $request->hangsanxuat_id;
        $sp->ten_san_pham = $request->ten_san_pham;
        $sp->slug = Str::slug($request->ten_san_pham, '-');
        $sp->don_gia = $request->don_gia;
        $sp->mo_ta = $request->motasanpham; // Lưu ý tên input là motasanpham
        
        if (!empty($path)) {
            $sp->hinh_anh = $path;
        }
        
        $sp->save();

        // CẬP NHẬT ROUTE: Thêm 'admin.'
        return redirect()->route('admin.sanpham')->with('success', 'Thêm sản phẩm thành công!');
    }

    // 4. Form Sửa
    public function getSua($id)
    {
        $sanpham = SanPham::find($id);
        $danhmuc = DanhMuc::all();
        $hangsanxuat = HangSanXuat::all();
        // CẬP NHẬT VIEW
        return view('admin.sanpham.sua', compact('sanpham', 'danhmuc', 'hangsanxuat'));
    }

    // 5. Xử lý Sửa
    public function postSua(Request $request, $id)
    {
        $request->validate([
            'ten_san_pham' => ['required', 'max:255', 'unique:sanpham,ten_san_pham,' . $id],
            'don_gia' => ['required', 'numeric', 'min:0'],
            'hinhanh' => ['nullable', 'image', 'max:2048'],
        ]);

        $sp = SanPham::find($id);
        $path = '';

        if ($request->hasFile('hinhanh')) {
            if (!empty($sp->hinh_anh)) {
                Storage::delete($sp->hinh_anh);
            }

            $dm = DanhMuc::find($request->danhmuc_id);
            $folderName = 'uploads/' . $dm->slug;

            if (!Storage::exists($folderName)) {
                Storage::makeDirectory($folderName);
            }

            $file = $request->file('hinhanh');
            $extension = $file->extension();
            $filename = Str::slug($request->ten_san_pham, '-') . '.' . $extension;
            $path = Storage::putFileAs($folderName, $file, $filename);
        }

        $sp->danhmuc_id = $request->danhmuc_id;
        $sp->hangsanxuat_id = $request->hangsanxuat_id;
        $sp->ten_san_pham = $request->ten_san_pham;
        $sp->slug = Str::slug($request->ten_san_pham, '-');
        $sp->don_gia = $request->don_gia;
        $sp->mo_ta = $request->motasanpham;
        
        if (!empty($path)) {
            $sp->hinh_anh = $path;
        }

        $sp->save();

        // CẬP NHẬT ROUTE
        return redirect()->route('admin.sanpham')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // 6. Xóa
    public function getXoa($id)
    {
        $sp = SanPham::find($id);
        
        if (!empty($sp->hinh_anh)) {
            Storage::delete($sp->hinh_anh);
        }

        $sp->delete();
        // CẬP NHẬT ROUTE
        return redirect()->route('admin.sanpham')->with('success', 'Đã xóa sản phẩm!');
    }

    // Hàm Xử lý Nhập (Import)
    public function postNhap(Request $request)
    {
        $request->validate([
            'file_excel' => ['required', 'mimes:xlsx,xls,csv']
        ]);

        try {
            Excel::import(new SanPhamImport, $request->file('file_excel'));
            // CẬP NHẬT ROUTE
            return redirect()->route('admin.sanpham')->with('success', 'Nhập dữ liệu từ Excel thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi nhập liệu: ' . $e->getMessage());
        }
    }

    // Hàm Xử lý Xuất (Export)
    public function getXuat()
    {
        return Excel::download(new SanPhamExport, 'danh-sach-san-pham.xlsx');
    }

    protected function collectCategoryIds($categories, int $rootId): array
    {
        $ids = [$rootId];
        $childrenByParent = $categories->groupBy('parent_id');
        $stack = [$rootId];

        while (!empty($stack)) {
            $currentId = array_pop($stack);

            foreach ($childrenByParent->get($currentId, collect()) as $child) {
                $ids[] = $child->id;
                $stack[] = $child->id;
            }
        }

        return array_values(array_unique($ids));
    }
   
}
