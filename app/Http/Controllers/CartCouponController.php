<?php

namespace App\Http\Controllers;

use App\Models\MaGiamGia;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartCouponController extends Controller
{
    public function apply(Request $request): RedirectResponse
    {
        $code = strtoupper(trim((string) $request->input('ma_giam_gia')));

        if ($code === '') {
            return redirect()->back()->with('error', 'Vui long nhap ma giam gia.');
        }

        $coupon = MaGiamGia::whereRaw('UPPER(ma_code) = ?', [$code])->first();

        if (!$coupon) {
            return redirect()->back()->with('error', 'Ma giam gia khong ton tai!');
        }

        if ($coupon->ngay_ket_thuc && Carbon::now()->gt($coupon->ngay_ket_thuc)) {
            return redirect()->back()->with('error', 'Ma giam gia da het han!');
        }

        if (!empty($coupon->is_active) && (int) $coupon->is_active !== 1) {
            return redirect()->back()->with('error', 'Ma giam gia hien khong hoat dong!');
        }

        if ((int) $coupon->so_luong_cho_phep > 0 && (int) $coupon->so_luong_da_dung >= (int) $coupon->so_luong_cho_phep) {
            return redirect()->back()->with('error', 'Ma giam gia da het luot su dung!');
        }

        session()->put('coupon', [
            'code' => $coupon->ma_code,
            'giam' => (float) $coupon->gia_tri_giam,
        ]);

        return redirect()->back()->with('success', 'Ap dung ma giam gia thanh cong!');
    }

    public function remove(): RedirectResponse
    {
        session()->forget('coupon');

        return redirect()->route('frontend.giohang')->with('success', 'Da xoa ma giam gia khoi gio hang.');
    }
}
