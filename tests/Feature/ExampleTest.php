<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Ứng dụng nạp được route trang chủ.
     */
    public function test_the_frontend_home_route_is_registered(): void
    {
        $this->assertTrue(Route::has('frontend.home'));
    }
}
