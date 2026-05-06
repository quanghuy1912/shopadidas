<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\DanhMucBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DanhMucBannerController extends Controller
{
    public function getDanhSach(Request $request)
    {
        $selectedCategoryFilter = (string) $request->query('danhmuc_id', 'all');
        $selectedCategoryId = ctype_digit($selectedCategoryFilter) ? (int) $selectedCategoryFilter : null;

        $danhmuc = DanhMuc::orderBy('id')->get();
        $bannerQuery = DanhMucBanner::with('danhMuc')->orderBy('thu_tu')->orderByDesc('id');

        if ($selectedCategoryId !== null) {
            $bannerQuery->where('danhmuc_id', $selectedCategoryId);
        }

        $banner = $bannerQuery->paginate(12)->withQueryString();

        return view('admin.danhmuc_banner.danhsach', compact('banner', 'danhmuc', 'selectedCategoryId', 'selectedCategoryFilter'));
    }

    public function getThem(Request $request)
    {
        $danhmuc = DanhMuc::orderBy('id')->get();
        $selectedCategoryId = $request->integer('danhmuc_id');

        return view('admin.danhmuc_banner.them', compact('danhmuc', 'selectedCategoryId'));
    }

    public function postThem(Request $request)
    {
        $data = $request->validate([
            'danhmuc_id' => ['required', 'exists:danhmuc,id'],
            'tieu_de' => ['nullable', 'string', 'max:255'],
            'mo_ta' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'thu_tu' => ['nullable', 'integer', 'min:0'],
            'hinh_anh' => ['required', 'image', 'max:2048'],
            'kich_hoat' => ['nullable', 'boolean'],
        ]);

        $banner = new DanhMucBanner();
        $banner->fill([
            'danhmuc_id' => $data['danhmuc_id'],
            'tieu_de' => $data['tieu_de'] ?? null,
            'mo_ta' => $data['mo_ta'] ?? null,
            'link' => $data['link'] ?? null,
            'thu_tu' => $data['thu_tu'] ?? 0,
            'kich_hoat' => $request->boolean('kich_hoat'),
        ]);

        $banner->hinh_anh = $this->storeBannerImage($request, $banner->danhmuc_id, $banner->thu_tu);
        $banner->save();

        return redirect()
            ->route('admin.danhmuc-banner', ['danhmuc_id' => $banner->danhmuc_id])
            ->with('success', 'Da them banner danh muc thanh cong!');
    }

    public function getSua($id)
    {
        $banner = DanhMucBanner::findOrFail($id);
        $danhmuc = DanhMuc::orderBy('id')->get();

        return view('admin.danhmuc_banner.sua', compact('banner', 'danhmuc'));
    }

    public function postSua(Request $request, $id)
    {
        $data = $request->validate([
            'danhmuc_id' => ['required', 'exists:danhmuc,id'],
            'tieu_de' => ['nullable', 'string', 'max:255'],
            'mo_ta' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'thu_tu' => ['nullable', 'integer', 'min:0'],
            'hinh_anh' => ['nullable', 'image', 'max:2048'],
            'kich_hoat' => ['nullable', 'boolean'],
        ]);

        $banner = DanhMucBanner::findOrFail($id);
        $banner->fill([
            'danhmuc_id' => $data['danhmuc_id'],
            'tieu_de' => $data['tieu_de'] ?? null,
            'mo_ta' => $data['mo_ta'] ?? null,
            'link' => $data['link'] ?? null,
            'thu_tu' => $data['thu_tu'] ?? 0,
            'kich_hoat' => $request->boolean('kich_hoat'),
        ]);

        if ($request->hasFile('hinh_anh')) {
            if (!empty($banner->hinh_anh)) {
                Storage::delete($banner->hinh_anh);
            }

            $banner->hinh_anh = $this->storeBannerImage($request, $banner->danhmuc_id, $banner->thu_tu);
        }

        $banner->save();

        return redirect()
            ->route('admin.danhmuc-banner', ['danhmuc_id' => $banner->danhmuc_id])
            ->with('success', 'Da cap nhat banner danh muc thanh cong!');
    }

    public function getXoa($id)
    {
        $banner = DanhMucBanner::findOrFail($id);
        $selectedCategoryId = $banner->danhmuc_id;

        if (!empty($banner->hinh_anh)) {
            Storage::delete($banner->hinh_anh);
        }

        $banner->delete();

        return redirect()
            ->route('admin.danhmuc-banner', ['danhmuc_id' => $selectedCategoryId])
            ->with('success', 'Da xoa banner danh muc thanh cong!');
    }

    protected function storeBannerImage(Request $request, int $categoryId, int $order = 0): string
    {
        $danhMuc = DanhMuc::findOrFail($categoryId);
        $file = $request->file('hinh_anh');
        $filename = $danhMuc->slug . '-' . time() . '-' . $order . '.' . $file->extension();

        return Storage::putFileAs('uploads/danh-muc-banner', $file, $filename);
    }
}
