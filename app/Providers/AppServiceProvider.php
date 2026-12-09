<?php

namespace App\Providers;

require_once app_path('helpers.php');

use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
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
        Paginator::useBootstrapFive();

        // Share notifications & statistics with admin layout views
        View::composer('admin.*', function ($view) {
            try {
                if (Schema::hasTable('contact_messages')) {
                    $unreadIntakeCount = \App\Models\ContactMessage::where('status', 'unread')->count();
                    $recentIntakes = \App\Models\ContactMessage::orderBy('created_at', 'desc')->take(6)->get();

                    $view->with('unreadIntakeCount', $unreadIntakeCount);
                    $view->with('recentIntakes', $recentIntakes);
                }
            } catch (\Throwable $e) {
                // Fail silently during initial setup
            }
        });

        // Share common data with public layout views
        View::composer('public.*', function ($view) {
            try {
                if (Schema::hasTable('menus')) {
                    $headerMenus = Menu::where('location', 'header')
                        ->whereNull('parent_id')
                        ->where('is_active', true)
                        ->with(['children' => function ($q) {
                            $q->where('is_active', true)->orderBy('sort_order', 'asc')->with('page');
                        }, 'page'])
                        ->orderBy('sort_order', 'asc')
                        ->get();

                    $footerMenus = Menu::where('location', 'footer')
                        ->whereNull('parent_id')
                        ->where('is_active', true)
                        ->with(['children' => function ($q) {
                            $q->where('is_active', true)->orderBy('sort_order', 'asc')->with('page');
                        }, 'page'])
                        ->orderBy('sort_order', 'asc')
                        ->get();

                    $view->with('headerMenus', $headerMenus);
                    $view->with('footerMenus', $footerMenus);
                }

                if (Schema::hasTable('settings')) {
                    $siteSettings = Setting::all()->keyBy('key');
                    $view->with('siteSettings', $siteSettings);
                }

                if (Schema::hasTable('languages')) {
                    $activeLanguages = app(\App\Services\LanguageService::class)->getActiveLanguages();
                    $view->with('activeLanguages', $activeLanguages);
                }

                if (Schema::hasTable('practice_areas')) {
                    $footerPracticeAreas = \App\Models\PracticeArea::active()->take(6)->get();
                    $view->with('footerPracticeAreas', $footerPracticeAreas);
                }
            } catch (\Throwable $e) {
                // Fail silently during initial setup
            }
        });
    }
}
