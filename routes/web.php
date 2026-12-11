<?php

use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminCompanyProfileController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminSpeakerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SpeakerController;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Speaker;
use Illuminate\Support\Facades\Route;

// ================= HALAMAN PUBLIK (FRONTEND) =================
Route::get('/', function () {
    $featuredSpeakers = Speaker::take(3)->get();
    $latestArticles = Article::orderBy('published_at', 'desc')->take(3)->get();$profile = CompanyProfile::first();
    return view('pages.home', compact('featuredSpeakers', 'latestArticles', 'profile'));
})->name('home');

Route::get('/tentang-kami', function () {
    $profile = CompanyProfile::first();
    return view('pages.about', compact('profile'));
})->name('about');

Route::get('/produk', [SpeakerController::class, 'index'])->name('speakers.index');
Route::get('/produk/{speaker}', [SpeakerController::class, 'show'])->name('speakers.show');

Route::get('/artikel', function () {
    $articles = Article::orderBy('published_at', 'desc')->get();
    return view('pages.articles', compact('articles'));
})->name('articles.public');

Route::get('/artikel/{article}', function (Article $article) {
    return view('pages.article_detail', compact('article'));
})->name('articles.show');

Route::get('/galeri', function () {
    $galleries = Gallery::latest()->get();
    return view('pages.galleries', compact('galleries'));
})->name('galleries.public');

Route::get('/kontak', function () {
    $profile = CompanyProfile::first();
    return view('pages.contact', compact('profile'));
})->name('contact');

// ================= AUTHENTICATION MANUAL =================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= BACKEND ADMINISTRATOR (DILINDUNGI MIDDLEWARE) =================
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Report PDF Produk Speaker
    Route::get('/speakers/export-pdf', [AdminSpeakerController::class, 'exportPdf'])->name('speakers.pdf');

    // CRUD 4 Modul Wajib
    Route::resource('speakers', AdminSpeakerController::class)->except(['show']);
    Route::resource('articles', AdminArticleController::class)->except(['show']);
    Route::resource('galleries', AdminGalleryController::class)->except(['show']);
    Route::resource('profiles', AdminCompanyProfileController::class)->except(['show']);
});