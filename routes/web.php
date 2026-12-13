<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MaterialController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Auth::routes(['register' => false]); // Only login

Route::middleware(['admin'])->group( function () {
    // Home//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/', [HomeController::class, 'index']);

    // Admin//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [AdminController::class, 'update'])->name('profile.update');
    Route::get('/admins', [AdminController::class, 'index'])->name('admins');
    Route::get('/admins/details/{id}', [AdminController::class, 'details'])->name('admin.details');
    Route::get('admins/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('admins/store', [AdminController::class, 'store'])->name('admin.store');
    Route::post('admins/destroy/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
    Route::get('admins/{adminId}/languages/{languageId}/materials', [AdminController::class, 'languageMaterials'])
        ->name('admin.language.materials');

    // User//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('user/details/{id}', [UserController::class, 'details'])->name('user.details');
    Route::get('/users/{user}/languages/{language}/cards', [UserController::class, 'languageCards'])
        ->name('users.languages.cards');

    // Language//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    Route::get('/languages', [LanguageController::class, 'index'])->name('languages');
    Route::get('/language/details/{id}', [LanguageController::class, 'details'])->name('language.details');
    Route::post('/language/create', [LanguageController::class, 'store'])->name('language.store');
    Route::put('/language/{id}', [LanguageController::class, 'update'])->name('language.update');
    Route::post('/language/destroy', [LanguageController::class, 'destroy'])->name('language.destroy');

    // Materials//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    Route::get('/videos', [MaterialController::class, 'videos'])->name('videos');
    Route::get('/video/create', [MaterialController::class, 'createVideo'])->name('video.create');
    Route::post('/video/store', [MaterialController::class, 'storeVideo'])->name('video.store');
    Route::get('/video/edit/{id}', [MaterialController::class, 'editVideo'])->name('video.edit');
    Route::post('/video/update/{id}', [MaterialController::class, 'updateVideo'])->name('video.update');

    // Articles//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    Route::get('/articles', [MaterialController::class, 'articles'])->name('articles');
    Route::get('/article/create', [MaterialController::class, 'createArticle'])->name('article.create');
    Route::post('/article/store', [MaterialController::class, 'storeArticle'])->name('article.store');
    Route::get('/article/{material}/show', [MaterialController::class, 'showArtilce'])->name('article.show');
    Route::get('/article/edit/{id}', [MaterialController::class, 'editArticle'])->name('article.edit');
    Route::post('/article/update/{id}', [MaterialController::class, 'updateArticle'])->name('article.update');

    // Decks//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    Route::get('/decks', [MaterialController::class, 'decks'])->name('decks');
    Route::get('/decks/create', [MaterialController::class, 'createDeck'])->name('deck.create');
    Route::post('/decks/store', [MaterialController::class, 'storeDeck'])->name('deck.store');
    Route::get('/deck/{material}/show', [MaterialController::class, 'showDeck'])->name('deck.show');
    Route::get('/deck/edit/{id}', [MaterialController::class, 'editDeck'])->name('deck.edit');
    Route::post('/deck/update/{id}', [MaterialController::class, 'updateDeck'])->name('deck.update');
    Route::get('/admin/materials/download-template', [MaterialController::class, 'downloadTemplate'])->name('admin.materials.download-template');
});

