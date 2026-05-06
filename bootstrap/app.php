<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // Đăng ký middleware
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // --- BỔ SUNG ĐOẠN NÀY: Chuyển hướng người dùng đã đăng nhập ---
        $middleware->redirectUsersTo(function (Request $request) {
            // Kiểm tra nếu đã đăng nhập
            if (Auth::check()) {
                // Nếu là Admin -> Về trang Dashboard Admin
                if (Auth::user()->role == 'admin') {
                    return route('admin.home');
                }
                // Nếu là Khách hàng -> Về trang Chủ Shop
                return route('frontend.home');
            }
            
            // Nếu chưa đăng nhập thì về trang login
            return route('login');
        });
        // ---------------------------------------------------------------

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();