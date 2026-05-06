<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; // Cần import Str để tạo username

class UserController extends Controller
{
    // 1. Xem danh sách
    public function getDanhSach()
    {
        $users = User::paginate(10);
        return view('admin.user.danhsach', compact('users'));
    }

    // 2. Form Thêm mới
    public function getThem()
    {
        return view('admin.user.them');
    }

    // 3. Xử lý Thêm mới
    public function postThem(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required'],
        ]);

        $orm = new User();
        $orm->name = $request->name;
        $orm->email = $request->email;
        // BỔ SUNG: Tạo username từ email (ví dụ: 'user@gmail.com' -> 'user')
        $orm->username = Str::before($request->email, '@'); 
        $orm->password = Hash::make($request->password);
        $orm->role = $request->role; 
        $orm->save();

        return redirect()->route('admin.user')->with('success', 'Đã thêm tài khoản mới!');
    }

    // 4. Form Sửa
    public function getSua($id)
    {
        $user = User::find($id);
        return view('admin.user.sua', compact('user'));
    }

    // 5. Xử lý Sửa
    public function postSua(Request $request, $id)
    {
        // Validation (Thêm kiểm tra 'password' là 'nullable' ở đây)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
            'role' => ['required'],
            'password' => ['nullable', 'min:8', 'confirmed'], // Thêm nullable
        ]);

        $orm = User::find($id);
        $orm->name = $request->name;
        $orm->email = $request->email;
        // CẬP NHẬT: Username khi sửa email
        $orm->username = Str::before($request->email, '@'); 
        $orm->role = $request->role;

        // Nếu có nhập mật khẩu mới (kiểm tra password không rỗng hoặc có checkbox), thì mới đổi
        // Logic này tối ưu hơn vì tận dụng được luật 'nullable' trên
        if (!empty($request->password)) { 
            $orm->password = Hash::make($request->password);
        }

        $orm->save();

        return redirect()->route('admin.user')->with('success', 'Đã cập nhật tài khoản!');
    }

    // 6. Xóa
    public function getXoa($id)
    {
        $orm = User::find($id);
        $orm->delete();
        return redirect()->route('admin.user')->with('success', 'Đã xóa tài khoản!');
    }
}