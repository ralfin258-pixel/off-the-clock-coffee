<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\MenuReportController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Models\CompanyProfile;
use App\Http\Controllers\PublicArticleController;

// Halaman utama
Route::get('/', function () {
    return view('home');
});

// Halaman tentang
Route::get('/tentang', function () {
    $profile = CompanyProfile::first();
    return view('about', compact('profile'));
});

// Halaman menu kopi
Route::get('/menu-kopi', [MenuController::class, 'index']);

// Halaman kontak
Route::get('/kontak', function () {
    return view('contact');
});

// Artikel Publik
Route::get('/artikel', [PublicArticleController::class, 'index'])
    ->name('articles.index');

Route::get('/artikel/{slug}', [PublicArticleController::class, 'show'])
    ->name('articles.show');
    
// Login dan Logout Admin
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Dashboard Admin (hanya untuk pengguna yang sudah login)
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    Route::get('/admin/menus/pdf', [MenuReportController::class, 'index'])
        ->name('admin.menus.pdf');

    Route::resource('/admin/menus', AdminMenuController::class)->names('admin.menus');

    Route::resource('/admin/articles', ArticleController::class)->names('admin.articles');

    Route::get('/admin/company-profile', [CompanyProfileController::class, 'index'])
    ->name('admin.company-profile.index');

    Route::put('/admin/company-profile', [CompanyProfileController::class, 'update'])
    ->name('admin.company-profile.update');
});