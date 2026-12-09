<?php

use App\Http\Controllers\Admin\AboutSectionController as AdminAboutSectionController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LanguageController as AdminLanguageController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PartnerController as AdminPartnerController;
use App\Http\Controllers\Admin\PracticeAreaController as AdminPracticeAreaController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;
use App\Http\Controllers\Admin\TeamMemberController as AdminTeamMemberController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\TranslationApiController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LanguageController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\PracticeAreaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Reliable Media File Serving (Works on cPanel/Shared Hosting & Local)
|--------------------------------------------------------------------------
*/
Route::get('/media/{path}', function (string $path) {
    $clean = ltrim(str_replace('\\', '/', $path), '/');
    if ($clean === '' || str_contains($clean, '..')) {
        abort(404);
    }

    $candidates = [
        storage_path('app/public/' . $clean),
        public_path($clean),
        public_path('uploads/settings/' . basename($clean)),
        storage_path('app/public/uploads/settings/' . basename($clean)),
    ];

    foreach ($candidates as $fullPath) {
        if (is_file($fullPath)) {
            return response()->file($fullPath, [
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }
    }

    abort(404);
})->where('path', '.*')->name('media.serve');

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('public.lang.switch');

Route::get('/practice-areas', [PracticeAreaController::class, 'index'])->name('public.practice-areas');
Route::get('/practice-area/{slug}', [PracticeAreaController::class, 'show'])->name('public.practice-area');

Route::get('/articles', [ArticleController::class, 'index'])->name('public.articles');
Route::get('/article/{slug}', [ArticleController::class, 'show'])->name('public.article');
Route::get('/blog', [ArticleController::class, 'index'])->name('public.blog');
Route::get('/blog/{slug}', [ArticleController::class, 'show'])->name('public.blog.show');

Route::get('/page/{slug}', [PageController::class, 'show'])->name('public.page');
Route::post('/consultation', [ContactController::class, 'store'])->name('public.contact.store');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

/*
|--------------------------------------------------------------------------
| Admin Protected Backoffice Routes (AdminLTE 4)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin.auth'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Google Translation API Ajax Endpoint
    Route::post('/api/translate', [TranslationApiController::class, 'translate'])->name('api.translate');

    // Hero Sliders CRUD
    Route::resource('sliders', AdminSliderController::class)->except(['show']);

    // About Genny Legal Office CRUD
    Route::resource('about-sections', AdminAboutSectionController::class)->except(['show']);

    // Dynamic Pages CRUD
    Route::resource('pages', AdminPageController::class)->except(['show']);
    Route::post('pages/{id}/add-to-menu', [AdminPageController::class, 'addToMenu'])->name('pages.add-to-menu');

    // Menu Builder CRUD
    Route::resource('menus', AdminMenuController::class)->except(['show']);

    // Practice Areas CRUD
    Route::resource('practice-areas', AdminPracticeAreaController::class)->except(['show']);

    // Blog Categories CRUD
    Route::resource('blog-categories', AdminBlogCategoryController::class)->except(['show']);

    // Articles / Blog Updates CRUD
    Route::resource('articles', AdminArticleController::class)->except(['show']);

    // Team Members / Advocates CRUD
    Route::resource('team-members', AdminTeamMemberController::class)->except(['show']);

    // Testimonials CRUD
    Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);

    // Partners & Alliances CRUD
    Route::resource('partners', AdminPartnerController::class)->except(['show']);

    // Consultation Inquiries CRUD
    Route::resource('contact-messages', AdminContactMessageController::class)->only(['index', 'show', 'destroy']);
    Route::patch('contact-messages/{id}/status', [AdminContactMessageController::class, 'updateStatus'])->name('contact-messages.status');

    // Languages & Flags CRUD
    Route::resource('languages', AdminLanguageController::class)->except(['show']);

    // General Settings CRUD
    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');
});
