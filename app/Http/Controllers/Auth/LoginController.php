<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;
    
    protected function redirectTo()
    {
        // Nếu là Admin -> Về trang Admin
        if (Auth::user()->role == 'admin') {
            return route('admin.home');
        }

        // Nếu là Khách -> Về trang Chủ
        return route('frontend.home');
    }

    public function username()
    {
        // Lấy giá trị người dùng nhập vào ô 'email'
        $identity = request()->get('email');
        
        // Kiểm tra xem đó là Email hay Username
        // Nếu là Email hợp lệ -> dùng cột 'email'
        // Nếu không -> dùng cột 'username'
        if (filter_var($identity, FILTER_VALIDATE_EMAIL)) {
            $fieldName = 'email';
        } else {
            $fieldName = 'username';
        }
        
        // Merge lại request để Laravel biết trường nào cần kiểm tra trong CSDL
        request()->merge([$fieldName => $identity]);
        
        return $fieldName;
    }
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
