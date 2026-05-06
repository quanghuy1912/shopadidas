<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DanhMucController extends Controller
{
    // 1. Hiển thị danh sách
    public function getDanhSach(Request $request)
    {
        $selectedParentId = $request->integer('parent_id') ?: null;
        $selectedChildId = $request->integer('child_id') ?: null;
        $selectedGrandchildId = $request->integer('grandchild_id') ?: null;

        $danhmucQuery = DanhMuc::with(['parent', 'banners'])
            ->withCount(['children', 'SanPham']);
        $allDanhMuc = DanhMuc::orderBy('id')->get();
        $targetCategoryId = $selectedGrandchildId ?? $selectedChildId ?? $selectedParentId;

        if ($targetCategoryId !== null) {
            $danhmucQuery->whereIn('id', $this->collectCategoryIds($allDanhMuc, $targetCategoryId));
        }

        $danhmuc = $danhmucQuery->orderBy('id')->get();
        // CẬP NHẬT VIEW: Thêm 'admin.'
        return view('admin.danhmuc.danhsach', compact(
            'danhmuc',
            'allDanhMuc',
            'selectedParentId',
            'selectedChildId',
            'selectedGrandchildId'
        ));
    }

    // 2. Hiện form thêm mới
    public function getThem()
    {
        // CẬP NHẬT VIEW
        $danhmucCha = DanhMuc::orderBy('id')->get();
        return view('admin.danhmuc.them', compact('danhmucCha'));
    }

    // 3. Xử lý thêm mới
    public function postThem(Request $request)
    {
        $request->validate([
            'ten_danhmuc' => ['required', 'string', 'max:255', 'unique:danhmuc'],
            'parent_id' => ['nullable', 'exists:danhmuc,id'],
            'banner_anh' => ['nullable', 'image', 'max:2048']
        ]);

        $orm = new DanhMuc();
        $orm->ten_danhmuc = $request->ten_danhmuc;
        $orm->slug = Str::slug($request->ten_danhmuc, '-');
        $orm->parent_id = $request->filled('parent_id') ? $request->parent_id : null;

        if ($request->hasFile('banner_anh')) {
            $file = $request->file('banner_anh');
            $filename = Str::slug($request->ten_danhmuc, '-') . '-' . time() . '.' . $file->extension();
            $orm->banner_anh = Storage::putFileAs('uploads/danh-muc', $file, $filename);
        }

        $orm->save();

        // CẬP NHẬT ROUTE: Thêm 'admin.'
        return redirect()->route('admin.danhmuc')->with('success', 'Đã thêm thành công!');
    }

    // 4. Hiện form sửa
    public function getSua($id)
    {
        $danhmuc = DanhMuc::find($id);
        // CẬP NHẬT VIEW
        $danhmucCha = DanhMuc::where('id', '<>', $id)->orderBy('id')->get();
        return view('admin.danhmuc.sua', compact('danhmuc', 'danhmucCha'));
    }

    // 5. Xử lý sửa
    public function postSua(Request $request, $id)
    {
        // CẬP NHẬT VALIDATION: Kiểm tra trùng tên, nhưng bỏ qua ID hiện tại
        $request->validate([
            'ten_danhmuc' => ['required', 'string', 'max:255', 'unique:danhmuc,ten_danhmuc,' . $id],
            'parent_id' => ['nullable', 'exists:danhmuc,id'],
            'banner_anh' => ['nullable', 'image', 'max:2048']
        ]);

        $orm = DanhMuc::find($id);
        $orm->ten_danhmuc = $request->ten_danhmuc;
        $orm->slug = Str::slug($request->ten_danhmuc, '-');
        $orm->parent_id = $request->filled('parent_id') ? $request->parent_id : null;

        if ($request->hasFile('banner_anh')) {
            if (!empty($orm->banner_anh)) {
                Storage::delete($orm->banner_anh);
            }

            $file = $request->file('banner_anh');
            $filename = Str::slug($request->ten_danhmuc, '-') . '-' . time() . '.' . $file->extension();
            $orm->banner_anh = Storage::putFileAs('uploads/danh-muc', $file, $filename);
        }

        $orm->save();

        // CẬP NHẬT ROUTE
        return redirect()->route('admin.danhmuc')->with('success', 'Đã cập nhật thành công!');
    }

    // 6. Xóa
    public function getXoa($id)
    {
        $orm = DanhMuc::withCount(['children', 'SanPham'])->findOrFail($id);

        if ($orm->children_count > 0) {
            return redirect()->route('admin.danhmuc')
                ->with('error', 'Khong the xoa danh muc nay vi van con danh muc con.');
        }

        if ($orm->san_pham_count > 0) {
            return redirect()->route('admin.danhmuc')
                ->with('error', 'Khong the xoa danh muc nay vi van con san pham lien ket.');
        }

        $orm->delete();
        
        // CẬP NHẬT ROUTE
        return redirect()->route('admin.danhmuc')->with('success', 'Đã xóa thành công!');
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
