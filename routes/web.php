<?php

use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AwardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommandeController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModeleController;
use App\Http\Controllers\Admin\ModeleImageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StorefrontHeaderController;
use App\Http\Controllers\Admin\HeaderMediaController;
use App\Http\Controllers\Admin\StylisteController;
use App\Http\Controllers\Admin\TemoignageController;
use App\Http\Controllers\Admin\TopbarController;
use App\Http\Controllers\PublicMediaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/media/{path}', PublicMediaController::class)
    ->where('path', '.*')
    ->name('media.show');

Route::get('/admin', fn () => redirect()->route(Auth::check() ? 'admin.dashboard' : 'admin.login'));
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'store'])->name('admin.login.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/guide', 'admin.guide.index')->name('guide.index');
    Route::get('/topbar', TopbarController::class)->name('topbar');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');
    Route::resource('modeles', ModeleController::class)->except('show');
    Route::patch('modeles/{modele}/toggle', [ModeleController::class, 'toggle'])->name('modeles.toggle');
    Route::post('modeles/{modele}/images', [ModeleImageController::class, 'store'])->name('modeles.images.store');
    Route::patch('modeles/{modele}/images/{image}/toggle', [ModeleImageController::class, 'toggle'])->name('modeles.images.toggle');
    Route::delete('modeles/{modele}/images/{image}', [ModeleImageController::class, 'destroy'])->name('modeles.images.destroy');
    Route::resource('commandes', CommandeController::class)->only('index', 'show', 'update');
    Route::resource('contacts', ContactController::class)->only('index', 'show', 'destroy');
    Route::patch('contacts/{contact}/toggle', [ContactController::class, 'toggle'])->name('contacts.toggle');
    Route::resource('temoignages', TemoignageController::class)->except('show');
    Route::patch('temoignages/{temoignage}/toggle', [TemoignageController::class, 'toggle'])->name('temoignages.toggle');
    Route::resource('about-sections', AboutSectionController::class)->except('show');
    Route::patch('about-sections/{about_section}/toggle', [AboutSectionController::class, 'toggle'])->name('about-sections.toggle');
    Route::resource('awards', AwardController::class)->except('show');
    Route::patch('awards/{award}/toggle', [AwardController::class, 'toggle'])->name('awards.toggle');
    Route::resource('stylistes', StylisteController::class)->except('show');
    Route::patch('stylistes/{styliste}/toggle', [StylisteController::class, 'toggle'])->name('stylistes.toggle');
    Route::get('en-tete', [StorefrontHeaderController::class, 'edit'])->name('storefront-header.edit');
    Route::get('en-tete/medias', [HeaderMediaController::class, 'index'])->name('header-media.index');
    Route::post('en-tete/medias', [HeaderMediaController::class, 'store'])->name('header-media.store');
    Route::patch('en-tete/medias/{headerMedia}/activer', [HeaderMediaController::class, 'activate'])->name('header-media.activate');
    Route::delete('en-tete/medias/{headerMedia}', [HeaderMediaController::class, 'destroy'])->name('header-media.destroy');
    Route::post('en-tete', [StorefrontHeaderController::class, 'update'])->name('storefront-header.update');
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::view('/{path?}', 'app')->where('path', '.*');
