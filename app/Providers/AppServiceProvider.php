<?php

namespace App\Providers;

use App\Models\BoSuuTap;
use App\Models\BaiViet;
use App\Models\ChuDe;
use App\Models\DanhMuc;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public const HOME = '/home';
    public const USER = '/khach-hang';
    public const ADMIN = '/admin';
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
    
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.partials.header', function ($view) {
            $headerMenuRoots = collect();
            $headerCollections = collect();
            $headerBrandCollections = collect();
            $headerArticleTopics = collect();
            $headerFeaturedArticles = collect();

            try {
                if (Schema::hasTable('danhmuc')) {
                    $headerMenuRoots = DanhMuc::query()
                        ->whereIn('slug', ['giay', 'nam', 'nu', 'tre-em', 'the-thao', 'outlet'])
                        ->with([
                            'children' => function ($query) {
                                $query->orderBy('id')->with(['children' => function ($childQuery) {
                                    $childQuery->orderBy('id');
                                }]);
                            },
                        ])
                        ->get()
                        ->keyBy('slug');
                }

                if (Schema::hasTable('bo_suu_tap')) {
                    $collections = BoSuuTap::query()
                        ->where('kich_hoat', 1)
                        ->with([
                            'mucs' => function ($query) {
                                $query->where('kich_hoat', 1)
                                    ->orderBy('thu_tu')
                                    ->with('danhMuc');
                            },
                        ])
                        ->orderBy('thu_tu')
                        ->get();

                    $headerCollections = $collections
                        ->filter(fn ($collection) => filled($collection->menu_group) && $collection->menu_group !== 'brands')
                        ->groupBy(fn ($collection) => $collection->menu_group);

                    $headerBrandCollections = $collections
                        ->filter(fn ($collection) => $collection->menu_group === 'brands')
                        ->values();
                }

                if (Schema::hasTable('chude')) {
                    $headerArticleTopics = ChuDe::query()
                        ->orderBy('tenchude')
                        ->get();
                }

                if (Schema::hasTable('baiviet') && Schema::hasTable('chude')) {
                    $headerFeaturedArticles = BaiViet::query()
                        ->where('kichhoat', 1)
                        ->with('ChuDe')
                        ->orderByDesc('created_at')
                        ->take(8)
                        ->get()
                        ->groupBy('chude_id');
                }
            } catch (Throwable) {
                // Keep header rendering resilient when database/schema is not ready.
            }

            $view->with([
                'headerMenuRoots' => $headerMenuRoots,
                'headerCollections' => $headerCollections,
                'headerBrandCollections' => $headerBrandCollections,
                'headerArticleTopics' => $headerArticleTopics,
                'headerFeaturedArticles' => $headerFeaturedArticles,
            ]);
        });
    }
}
