<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\SanPham;
use App\Models\DonHang;
use App\Models\DanhMuc;
use App\Models\DonHang_ChiTiet;
use App\Mail\DatHangThanhCongEmail;
use App\Models\ChuDe;
use App\Models\BaiViet;
use App\Models\BinhLuanBaiViet;
use Gloudemans\Shoppingcart\Facades\Cart;
use App\Models\MaGiamGia;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class HomeController extends Controller
{
    private function buildAddedToCartPayload($name, $price, $image, $bienthe, int $qty): array
{
    return [
        'name' => $name,
        'price' => number_format($price, 0, ',', '.') . ' Ã¢â€šÂ«',
        'image' => $image,
        'color' => optional($bienthe->MauSac)->ten_mau ?? 'N/A',
        'size'  => optional($bienthe->KichCo)->ten_kich_co ?? 'N/A',
        'qty' => $qty,
        'cart_count' => Cart::count(),
        'cart_total' => Cart::subtotal(0, ',', '.') . ' Ã¢â€šÂ«',
    ];
}

    private function buildCartSummaryPayload(): array
    {
        $cart = Cart::content();
        $rawTotal = 0;

        foreach ($cart as $item) {
            $rawTotal += $item->price * $item->qty;
        }

        $discount = session()->has('coupon') ? (float) session()->get('coupon')['giam'] : 0;
        $finalTotal = max($rawTotal - $discount, 0);

        return [
            'cart_count' => Cart::count(),
            'total' => number_format($rawTotal) . 'Ã„â€˜ÃŒÂ²',
            'grand_total' => number_format($finalTotal) . 'Ã„â€˜ÃŒÂ²',
            'empty' => Cart::count() == 0,
        ];
    }

    // 1. Trang chÃ¡Â»Â§
    public function getHome()
    {
        
        //$danhmuc = DanhMuc::all();
        //return view('frontend.home', compact('danhmuc'));
        $sanpham_moi = SanPham::whereNotNull('hinh_anh')
                              ->orderBy('created_at', 'desc')
                              ->take(8)
                              ->get();
                              
        return view('frontend.home', compact('sanpham_moi'));
    }


    public function getSanPham(Request $request, $tenloai_slug = '')
    {
        $danhmuc = DanhMuc::whereNull('parent_id')
        ->with('children')
        ->get();
        $danhmucCurrent = null;
        $categoryNavItems = collect();
        $breadcrumbs = collect();
        $categoryBanners = collect();
        $childCategoryGroups = collect();
        $featuredProducts = collect();
        $isCategoryLanding = false;
        $pageTitle = ' SÃ¡ÂºÂ£n phÃ¡ÂºÂ©m ';
        $query = SanPham::with('DanhMuc');

        if (!empty($tenloai_slug)) {
            $danhmucCurrent = DanhMuc::with(['parent.children', 'children.children'])
                ->where('slug', $tenloai_slug)
                ->firstOrFail();
            $ids = collect([$danhmucCurrent->id])
                ->merge($this->collectDescendantIds($danhmucCurrent))
                ->unique()
                ->values()
                ->all();

            $query->whereIn('danhmuc_id', $ids);

            $breadcrumbs = $this->buildCategoryBreadcrumbs($danhmucCurrent);
            $pageTitle = $danhmucCurrent->ten_danhmuc;

            if ($danhmucCurrent->children->isNotEmpty()) {
                $categoryNavItems = $this->buildCategoryNavItems($danhmucCurrent->children);
            } elseif ($danhmucCurrent->parent) {
                $categoryNavItems = $this->buildCategoryNavItems($danhmucCurrent->parent->children);
            }

            if ($danhmucCurrent->children->isNotEmpty()) {
                $isCategoryLanding = true;
                $categoryBanners = $danhmucCurrent->banners()
                    ->where('kich_hoat', 1)
                    ->orderBy('thu_tu')
                    ->orderBy('id')
                    ->get();
                $childCategoryGroups = $this->buildChildCategoryGroups($danhmucCurrent);
            }
        }

        if ($request->has('keyword') && !empty($request->keyword)) {
            $keyword = $request->keyword;
            $query->where('ten_san_pham', 'LIKE', "%{$keyword}%");
        }

        $sort = $request->sort ?? 'date_desc'; // MÃ„â€šÃ‚Â¡Ãƒâ€šÃ‚ÂºÃƒâ€šÃ‚Â·c Ã„â€šÃ¢â‚¬Å¾ÃƒÂ¢Ã¢â€šÂ¬Ã‹Å“Ã„â€šÃ‚Â¡Ãƒâ€šÃ‚Â»ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¹nh lÃ„â€šÃ†â€™Ãƒâ€šÃ‚Â  mÃ„â€šÃ‚Â¡Ãƒâ€šÃ‚Â»ÃƒÂ¢Ã¢â€šÂ¬Ã‚Âºi nhÃ„â€šÃ‚Â¡Ãƒâ€šÃ‚ÂºÃƒâ€šÃ‚Â¥t
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('don_gia', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('don_gia', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('ten_san_pham', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('ten_san_pham', 'desc');
                break;
            case 'date_asc':
                $query->orderBy('created_at', 'asc');
                break;
            default: // date_desc
                $query->orderBy('created_at', 'desc');
                break;
        }

        $sanpham = $query->paginate(12)->withQueryString();
        $featuredProducts = $isCategoryLanding
            ? (clone $query)->take(8)->get()
            : collect();

        return view('frontend.sanpham', compact(
            'sanpham',
            'danhmuc',
            'danhmucCurrent',
            'categoryNavItems',
            'breadcrumbs',
            'pageTitle',
            'categoryBanners',
            'childCategoryGroups',
            'featuredProducts',
            'isCategoryLanding'
        ));
    }

    private function collectDescendantIds(DanhMuc $category): Collection
    {
        $children = $category->relationLoaded('children')
            ? $category->children
            : $category->children()->with('children')->get();

        return $children->flatMap(function (DanhMuc $child) {
            return collect([$child->id])->merge($this->collectDescendantIds($child));
        })->unique()->values();
    }

    private function buildCategoryBreadcrumbs(DanhMuc $category): Collection
    {
        $breadcrumbs = collect();
        $current = $category;

        while ($current) {
            $breadcrumbs->prepend($current);
            $current = $current->relationLoaded('parent')
                ? $current->parent
                : $current->parent()->first();
        }

        return $breadcrumbs;
    }

    private function buildCategoryNavItems(Collection $categories): Collection
    {
        return $categories
            ->sortBy('id')
            ->values()
            ->map(function (DanhMuc $category) {
                $categoryIds = collect([$category->id])
                    ->merge($this->collectDescendantIds($category))
                    ->unique()
                    ->values()
                    ->all();

                $category->san_pham_count = SanPham::whereIn('danhmuc_id', $categoryIds)->count();

                return $category;
            });
    }

    private function buildChildCategoryGroups(DanhMuc $category): Collection
    {
        return $category->children
            ->sortBy('id')
            ->values()
            ->map(function (DanhMuc $child) {
                $leafCategories = $child->children->isNotEmpty()
                    ? $child->children->sortBy('id')->values()
                    : collect([$child]);

                $items = $leafCategories->map(function (DanhMuc $leafCategory) {
                    $categoryIds = collect([$leafCategory->id])
                        ->merge($this->collectDescendantIds($leafCategory))
                        ->unique()
                        ->values()
                        ->all();

                    $leafCategory->san_pham_count = SanPham::whereIn('danhmuc_id', $categoryIds)->count();
                    $leafCategory->landing_image = $leafCategory->banner_anh;

                    $firstBanner = $leafCategory->banners()
                        ->where('kich_hoat', 1)
                        ->orderBy('thu_tu')
                        ->orderBy('id')
                        ->first();

                    if ($firstBanner) {
                        $leafCategory->landing_image = $firstBanner->hinh_anh;
                    }

                    return $leafCategory;
                });

                return (object) [
                    'id' => $child->id,
                    'ten_danhmuc' => $child->ten_danhmuc,
                    'slug' => $child->slug,
                    'items' => $items,
                ];
            });
    }

    public function getSanPham_ChiTiet($tenloai_slug = '', $tensanpham_slug = '')
    {
        
        $sanpham = \App\Models\SanPham::where('slug', $tensanpham_slug)->firstOrFail();

        $sanpham_lienquan = \App\Models\SanPham::where('danhmuc_id', $sanpham->danhmuc_id)
                                               ->where('id', '<>', $sanpham->id)
                                               ->take(4) //  4  
                                               ->get();
        return view('frontend.sanpham_chitiet', compact('sanpham', 'sanpham_lienquan'));
    }

    public function postApDungGiamGia(Request $request)
    {
        $code = $request->ma_giam_gia;
        $coupon = MaGiamGia::where('ma_code', $code)->first();

        if (!$coupon) {
            return redirect()->back()->with('error', 'MÃƒÂ£ giÃ¡ÂºÂ£m giÃƒÂ¡ khÃƒÂ´ng tÃ¡Â»â€œn tÃ¡ÂºÂ¡i!');
        }

        if ($coupon->ngay_ket_thuc && Carbon::now()->gt($coupon->ngay_ket_thuc)) {
            return redirect()->back()->with('error', 'MÃƒÂ£ giÃ¡ÂºÂ£m giÃƒÂ¡ Ã„â€˜ÃƒÂ£ hÃ¡ÂºÂ¿t hÃ¡ÂºÂ¡n!');
        }

        // KiÃ¡Â»Æ’m tra sÃ¡Â»â€˜ lÃ†Â°Ã¡Â»Â£ng Ã„â€˜ÃƒÂ£ dÃƒÂ¹ng
        if ($coupon->so_luong_da_dung >= $coupon->so_luong_cho_phep) {
            return redirect()->back()->with('error', 'MÃƒÂ£ giÃ¡ÂºÂ£m giÃƒÂ¡ Ã„â€˜ÃƒÂ£ hÃ¡ÂºÂ¿t lÃ†Â°Ã¡Â»Â£t sÃ¡Â»Â­ dÃ¡Â»Â¥ng!');
        }

        // LÃ¡ÂºÂ¥y thÃƒÂ´ng tin giÃ¡ÂºÂ£m giÃƒÂ¡ vÃƒÂ  lÃ†Â°u vÃƒÂ o Session
        session()->put('coupon', [
            'code' => $coupon->ma_code,
            'giam' => $coupon->gia_tri_giam, // SÃ¡Â»â€˜ tiÃ¡Â»Ân hoÃ¡ÂºÂ·c phÃ¡ÂºÂ§n trÃ„Æ’m giÃ¡ÂºÂ£m giÃƒÂ¡ (tÃƒÂ¹y logic bÃƒÂ¡n hÃƒÂ ng)
        ]);

        return redirect()->back()->with('success', 'KhÃƒÂ´ng ÃƒÂ¡p dÃ¡Â»Â¥ng Ã„â€˜Ã†Â°Ã¡Â»Â£c mÃƒÂ£ giÃ¡ÂºÂ£m giÃƒÂ¡!');
    }

    // 2. HÃ„Æ’ xÃƒÂ³a mÃƒÂ£ giÃ¡ÂºÂ£m giÃƒÂ¡

    public function getXoaGiamGia()
    {
        session()->forget('coupon');
        return redirect()->back()->with('success', 'Ã„ÂÃƒÂ£ xÃƒÂ³a mÃƒÂ£ giÃ¡ÂºÂ£m giÃƒÂ¡ khÃ¡Â»Âi giÃ¡Â»Â hÃƒÂ ng.');
    }
    // 5. Trang GiÃ¡Â»Â HÃƒÂ ng
    public function getGioHang()
    {
        // LÃ¡ÂºÂ¥y danh sÃƒÂ¡ch sÃ¡ÂºÂ£n phÃ¡ÂºÂ©m trong giÃ¡Â»Â hÃƒÂ ng
        $cart = Cart::content();
        $total = Cart::subtotal(0, ',', '.'); //  tinh tong tien
        return view('frontend.giohang', compact('cart', 'total'));
    }

public function getGioHang_Them($tensanpham_slug)
{
    $sanpham = \App\Models\SanPham::where('tensanpham_slug', $tensanpham_slug)
                                  ->orWhere('slug', $tensanpham_slug)
                                  ->firstOrFail();

    $bienthe = \App\Models\BienTheSanPham::where('sanpham_id', $sanpham->id)
                ->where('so_luong_ton', '>', 0)
                ->first();

    if (!$bienthe || $bienthe->so_luong_ton <= 0) {
        return redirect()->back()->with('error', 'SÃ¡ÂºÂ£n phÃ¡ÂºÂ©m nÃƒÂ y hiÃ¡Â»â€¡n Ã„â€˜ÃƒÂ£ hÃ¡ÂºÂ¿t hÃƒÂ ng!');
    }

    $cartItem = \Cart::search(function ($cartItem, $rowId) use ($bienthe) {
        return $cartItem->id === $bienthe->id;
    })->first();

    if ($cartItem && ($cartItem->qty + 1) > $bienthe->so_luong_ton) {
        return redirect()->back()->with('error', 'SÃ¡Â»â€˜ lÃ†Â°Ã¡Â»Â£ng bÃƒÂ¡n chÃ¡Â»Ân vÃ†Â°Ã¡Â»Â£t quÃƒÂ¡ tÃ¡Â»â€œn kho hiÃ¡Â»â€¡n cÃƒÂ³!');
    }

    $name = $sanpham->ten_san_pham ? $sanpham->ten_san_pham : 'SÃ¡ÂºÂ£n phÃ¡ÂºÂ©m';
    $price = $sanpham->don_gia ? $sanpham->don_gia : 0;
    $image = $sanpham->hinh_anh ? $sanpham->hinh_anh : null;

    if ($image) {
        $image = preg_replace('#^(public/|/public/|storage/|/storage/)#', '', $image);
    }

    \Cart::add([
        'id'      => $bienthe->id,
        'name'    => $name,
        'qty'     => 1,
        'price'   => $price,
        'weight'  => 0,
        'options' => [
            'image'      => $image,
             'size'       => optional($bienthe->KichCo)->ten_kich_co ?? 'Std',
                'color'      => optional($bienthe->MauSac)->ten_mau ?? 'Std',
                'sanpham_id' => $sanpham->id,
        ]
    ]);

    $addedToCartData = $this->buildAddedToCartPayload($name, $price, $image, $bienthe, 1);

    return redirect()->back()
       ->with('success', 'Ã°Å¸â€ºâ€™ Ã„ÂÃƒÂ£ thÃƒÂªm vÃƒÂ o giÃ¡Â»Â hÃƒÂ ng!')
        ->with('added_to_cart', $addedToCartData);
}
public function postGioHang_Them(Request $request)
{
    $validator = Validator::make($request->all(), [
        'sanpham_id' => 'required|exists:sanpham,id',
        'qty'        => 'required|numeric|min:1',
    ]);

    if ($validator->fails()) {
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        return redirect()->back()->withErrors($validator)->withInput();
    }

    $sanpham = \App\Models\SanPham::find($request->sanpham_id);

    $query = \App\Models\BienTheSanPham::where('sanpham_id', $request->sanpham_id)
                ->where('so_luong_ton', '>', 0);

    if ($request->has('kichco_id') && $request->has('mausac_id')) {
        $query->where('kichco_id', $request->kichco_id)
              ->where('mausac_id', $request->mausac_id);
    }

    $bienthe = $query->first();

    if (!$bienthe) {
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'SÃ¡ÂºÂ£n phÃ¡ÂºÂ©m nÃƒÂ y tÃ¡ÂºÂ¡m hÃ¡ÂºÂ¿t hÃƒÂ ng!',
            ], 422);
        }

        return redirect()->back()->with('error', 'SÃ¡ÂºÂ£n phÃ¡ÂºÂ©m nÃƒÂ y tÃ¡ÂºÂ¡m hÃ¡ÂºÂ¿t hÃƒÂ ng!');
    }

    if ($request->qty > $bienthe->so_luong_ton) {
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kho chÃ¡Â»Â©a khÃƒÂ´ng cÃƒÂ²n Ã„â€˜Ã¡Â»Â§ sÃ¡Â»â€˜ lÃ†Â°Ã¡Â»Â£ng!',
            ], 422);
        }

       return redirect()->back()->with(
    'error',
    'Kho chÃ¡Â»â€° cÃƒÂ²n ' . $bienthe->so_luong_ton . ' sÃ¡ÂºÂ£n phÃ¡ÂºÂ©m!'
);
    }

$name  = $sanpham->ten_san_pham ? $sanpham->ten_san_pham : 'SÃ¡ÂºÂ£n phÃ¡ÂºÂ©m (MÃƒÂ£ ' . $sanpham->id . ')';
$price = $sanpham->don_gia ? $sanpham->don_gia : 0;
$image = $sanpham->hinh_anh ? $sanpham->hinh_anh : null;

    if ($image) {
        $image = preg_replace('#^(public/|/public/|storage/|/storage/)#', '', $image);
    }

    \Cart::add([
        'id'      => $bienthe->id,
        'name'    => $name,
        'qty'     => $request->qty,
        'price'   => $price,
        'weight'  => 0,
        'options' => [
            'image'      => $image,
            'size'  => optional($bienthe->KichCo)->ten_kich_co ?? 'Std',
            'color' => optional($bienthe->MauSac)->ten_mau ?? 'Std',
            'sanpham_id' => $sanpham->id,
        ]
    ]);

    $addedToCartData = $this->buildAddedToCartPayload($name, $price, $image, $bienthe, (int) $request->qty);

    if ($request->ajax() || $request->expectsJson()) {
        return response()->json([
            'status' => 'success',
            'message' => 'Ã„ÂÃƒÂ£ thÃƒÂªm vÃƒÂ o giÃ¡Â»Â hÃƒÂ ng!',
            'added_to_cart' => $addedToCartData,
        ]);
    }

    return redirect()->back()
        ->with('success', 'Ã„ÂÃƒÂ£ thÃƒÂªm vÃƒÂ o giÃ¡Â»Â hÃƒÂ ng!')
        ->with('added_to_cart', $addedToCartData);
}
    public function getGioHang_Xoa(Request $request, $row_id)
    {
        Cart::remove($row_id);

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(array_merge([
                'status' => 'success',
                'message' => 'Ã„ÂÃƒÂ£ xÃƒÂ³a sÃ¡ÂºÂ£n phÃ¡ÂºÂ©m khÃ¡Â»Âi giÃ¡Â»Â hÃƒÂ ng!',
                'row_id' => $row_id,
            ], $this->buildCartSummaryPayload()));
        }

        return redirect()->route('frontend.giohang')->with('success', 'Ã„ÂÃƒÂ£ xÃƒÂ³a sÃ¡ÂºÂ£n phÃ¡ÂºÂ©m khÃ¡Â»Âi giÃ¡Â»Â hÃƒÂ ng!');
    }

    public function getGioHang_Giam(Request $request, $row_id)
    {
        $row = Cart::get($row_id);

        if (!$row) {
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'SÃ¡ÂºÂ£n phÃ¡ÂºÂ©m khÃƒÂ´ng cÃƒÂ²n trong giÃ¡Â»Â hÃƒÂ ng.',
                ], 404);
            }

            return redirect()->route('frontend.giohang');
        }

        if ($row->qty > 1) {
            Cart::update($row_id, $row->qty - 1);
        }

        if ($request->ajax() || $request->expectsJson()) {
            $currentRow = Cart::get($row_id);
            $summary = $this->buildCartSummaryPayload();

            return response()->json([
                'status' => 'success',
                'row_id' => $row_id,
                'qty' => $currentRow->qty,
                'subtotal' => number_format($currentRow->price * $currentRow->qty) . 'Ã„â€˜ÃŒÂ²',
                'total' => $summary['total'],
                'grand_total' => $summary['grand_total'],
                'cart_count' => $summary['cart_count'],
                'empty' => $summary['empty'],
            ]);
        }

        return redirect()->route('frontend.giohang');
    }

    public function getGioHang_Tang(Request $request, $row_id)
    {
        $row = Cart::get($row_id);

        if (!$row) {
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'SÃ¡ÂºÂ£n phÃ¡ÂºÂ©m khÃƒÂ´ng cÃƒÂ²n trong giÃ¡Â»Â hÃƒÂ ng.',
                ], 404);
            }

            return redirect()->route('frontend.giohang');
        }

        Cart::update($row_id, $row->qty + 1);

        if ($request->ajax() || $request->expectsJson()) {
            $currentRow = Cart::get($row_id);
            $summary = $this->buildCartSummaryPayload();

            return response()->json([
                'status' => 'success',
                'row_id' => $row_id,
                'qty' => $currentRow->qty,
                'subtotal' => number_format($currentRow->price * $currentRow->qty) . 'Ã„â€˜ÃŒÂ²',
                'total' => $summary['total'],
                'grand_total' => $summary['grand_total'],
                'cart_count' => $summary['cart_count'],
                'empty' => $summary['empty'],
            ]);
        }

        return redirect()->route('frontend.giohang');
    }
    public function postGioHang_CapNhat(Request $request)
    {
        
        foreach ($request->qty as $rowId => $quantity) {
         
            $item = \Cart::get($rowId);
            
          
            $bienthe = \App\Models\BienTheSanPham::find($item->id);

            if (!$bienthe) {
                return redirect()->back()->with('error', 'CÃƒÂ²n sÃ¡ÂºÂ£n phÃ¡ÂºÂ©m khÃƒÂ´ng cÃƒÂ²n tÃ¡Â»â€œn tÃ¡ÂºÂ¡i, vui lÃƒÂ²ng xÃƒÂ³a giÃ¡Â»Â hÃƒÂ ng vÃƒÂ  chÃ¡Â»Ân lÃ¡ÂºÂ¡i.');
            }
        
            if ($quantity > $bienthe->so_luong_ton) {
                return redirect()->back()->with('error', 'SÃ¡ÂºÂ£n phÃ¡ÂºÂ©m ' . $item->name . ' chÃ¡Â»â€° cÃƒÂ²n ' . $bienthe->so_luong_ton . ' sÃ¡ÂºÂ£n phÃ¡ÂºÂ©m trong kho!');
            }

            
            \Cart::update($rowId, $quantity);
        }

        return redirect()->route('frontend.giohang')->with('success', 'CÃ¡ÂºÂ­p nhÃ¡ÂºÂ­t giÃ¡Â»Â hÃƒÂ ng thÃƒÂ nh cÃƒÂ´ng!');
    }

   
    public function getTuyenDung()
    {
        return view('frontend.tuyendung');
    }

    public function getLienHe()
    {
        return view('frontend.lienhe');
    }

    
    public function getDangKy()
    {
        return view('user.dangky');
    }

    public function getDangNhap()
    {
        return view('user.dangnhap');
    }

    public function getDatHangDemo()
    {
        if (!Auth::check()) return redirect()->route('login');
        
        $donhang = new DonHang();
        $donhang->user_id = Auth::user()->id;
        $donhang->tinhtrangdonhang_id = 1;
        $donhang->dien_thoai_giao_hang = '0939011900';
        $donhang->dia_chi_giao_hang = 'Demo Address';
        $donhang->save();

        $chitiet1 = new DonHang_ChiTiet();
        $chitiet1->donhang_id = $donhang->id;
        $chitiet1->bienthesanpham_id = 1; 
        $chitiet1->so_luong_ban = 1;
        $chitiet1->don_gia_ban = 5990000;
        $chitiet1->save();

        if (Auth::user()->email) {
            Mail::to(Auth::user()->email)->send(new DatHangThanhCongEmail($donhang));
        }

        return redirect()->route('frontend.home')->with('success', 'Demo thÃƒÂ nh cÃƒÂ´ng ');
    }

    public function getBaiViet($tenchude_slug = '')
    {
        if (empty($tenchude_slug)) {
            $title = 'Tin tá»©c';
            $baiviet = BaiViet::with('ChuDe')
                ->where('kichhoat', 1)
                ->where('kiemduyet', 1)
                ->orderBy('created_at', 'desc')
                ->paginate(9);

            if ($baiviet->isEmpty()) {
                $baiviet = BaiViet::with('ChuDe')
                    ->orderBy('created_at', 'desc')
                    ->paginate(9);
            }
        } else {
            $chude = ChuDe::where('tenchude_slug', $tenchude_slug)->firstOrFail();
            $title = $chude->tenchude;
            $baiviet = BaiViet::with('ChuDe')
                ->where('kichhoat', 1)
                ->where('kiemduyet', 1)
                ->where('chude_id', $chude->id)
                ->orderBy('created_at', 'desc')
                ->paginate(9);

            if ($baiviet->isEmpty()) {
                $baiviet = BaiViet::with('ChuDe')
                    ->where('chude_id', $chude->id)
                    ->orderBy('created_at', 'desc')
                    ->paginate(9);
            }
        }

        return view('frontend.baiviet', compact('title', 'baiviet'));
    }
    public function getBaiViet_ChiTiet($tenchude_slug = '', $tieude_slug = '')
    {
       
        $slug_without_ext = str_replace('.html', '', $tieude_slug);

    
        $parts = explode('-', $slug_without_ext);

     
        $baiviet_id = array_pop($parts);

        if (!is_numeric($baiviet_id)) {
            abort(404);
        }

    
        $baiviet = BaiViet::with(['ChuDe', 'User', 'BinhLuanBaiViet.User'])
            ->where('kichhoat', 1)
            ->where('kiemduyet', 1)
            ->where('id', $baiviet_id)
            ->first(); 

        if (!$baiviet) {
            $baiviet = BaiViet::with(['ChuDe', 'User', 'BinhLuanBaiViet.User'])
                ->where('id', $baiviet_id)
                ->firstOrFail();
        }

        $daxem = 'BV' . $baiviet_id;
        if (!session()->has($daxem)) {
            BaiViet::where('id', $baiviet_id)->increment('luotxem');
            session()->put($daxem, 1);
        }

        $baivietcungchuyemuc = BaiViet::where('kichhoat', 1)
            ->where('kiemduyet', 1)
            ->where('chude_id', $baiviet->chude_id)
            ->where('id', '!=', $baiviet_id)
            ->orderBy('created_at', 'desc')
            ->take(4)->get();

        if ($baivietcungchuyemuc->isEmpty()) {
            $baivietcungchuyemuc = BaiViet::where('chude_id', $baiviet->chude_id)
                ->where('id', '!=', $baiviet_id)
                ->orderBy('created_at', 'desc')
                ->take(4)
                ->get();
        }

        return view('frontend.baiviet_chitiet', compact('baiviet', 'baivietcungchuyemuc'));
    }

    public function postBinhLuan(Request $request)
    {
        $request->validate([
            'noidungbinhluan' => 'required|min:3|max:255',
            'baiviet_id' => 'required|exists:baiviet,id',
        ], [
            'noidungbinhluan.required' => 'Vui lÃƒÂ²ng nhÃ¡ÂºÂ­p nÃ¡Â»â„¢i dung bÃƒÂ¬nh luÃ¡ÂºÂ­n',
            'noidungbinhluan.min' => 'BÃƒÂ¬nh luÃ¡ÂºÂ­n phÃ¡ÂºÂ£i cÃƒÂ³ ÃƒÂ­t nhÃ¡ÂºÂ¥t 3 kÃƒÂ½ tÃ¡Â»Â±',
        ]);

        // 2.   CSDL
        $bl = new BinhLuanBaiViet();
        $bl->baiviet_id = $request->baiviet_id;
        
        $bl->user_id = Auth::id(); 
        
        $bl->noidungbinhluan = $request->noidungbinhluan;
        
      
        $bl->kiemduyet = 1; 
        
        $bl->kichhoat = 1;
        $bl->save();

        // 3. Quay  trang 
        return redirect()->back()->with('success', ' Ã„ÂÃƒÂ£ thÃƒÂ nh cÃƒÂ´ng!');
    }
    public function getGoogleLogin()
    {
        return Socialite::driver('google')->redirect();
    }
    
    public function getGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')
                ->setHttpClient(new \GuzzleHttp\Client(['verify' => false])) 
                ->stateless()
                ->user();
        } catch (Exception $e) {
            return redirect()->route('login')->with('warning', 'LÃ¡Â»â€”i xÃƒÂ¡c thÃ¡Â»Â±c. Xin vui lÃƒÂ²ng thÃ¡Â»Â­ lÃ¡ÂºÂ¡i!');
        }

        // KiÃ¡Â»Æ’m tra xem user Ã„â€˜ÃƒÂ£ tÃ¡Â»â€œn tÃ¡ÂºÂ¡i chÃ†Â°a
        $existingUser = User::where('email', $user->email)->first();

        if ($existingUser) {
            // NÃ¡ÂºÂ¿u ngÃ†Â°Ã¡Â»Âi dÃƒÂ¹ng Ã„â€˜ÃƒÂ£ tÃ¡Â»â€œn tÃ¡ÂºÂ¡i, Ã„â€˜Ã„Æ’ng nhÃ¡ÂºÂ­p cho hÃ¡Â»Â
            Auth::login($existingUser, true);
            return redirect()->route('frontend.home'); // ChuyÃ¡Â»Æ’n Ã„â€˜Ã¡ÂºÂ¿n trang chÃ¡Â»Â§
        } else {
            // NÃ¡ÂºÂ¿u ngÃ†Â°Ã¡Â»Âi dÃƒÂ¹ng chÃ†Â°a tÃ¡Â»â€œn tÃ¡ÂºÂ¡i, tÃ¡ÂºÂ¡o tÃƒÂ i khoÃ¡ÂºÂ£n mÃ¡Â»â€ºi
            $newUser = User::create([
                'name' => $user->name,
                'email' => $user->email,
                'username' => Str::before($user->email, '@'), 
                'password' => Hash::make('larashop@2023'), 
                'role' => 'user', 
                'google_id' => $user->id, 
            ]);

            // Sau khi tÃ¡ÂºÂ¡o tÃƒÂ i khoÃ¡ÂºÂ£n, Ã„â€˜Ã„Æ’ng nhÃ¡ÂºÂ­p cho ngÃ†Â°Ã¡Â»Âi dÃƒÂ¹ng

            Auth::login($newUser, true);
            return redirect()->route('frontend.home');
        }
    }
}



