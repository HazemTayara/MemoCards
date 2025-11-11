<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CardController;
use App\Http\Controllers\Api\TranslatorController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LanguageController;

Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
    Route::post('logout', 'logout')->middleware('auth:sanctum');

    // Email verification routes
    Route::post('email/verify', 'verifyEmail')->middleware(['throttle:6,1']);
    Route::post('email/resend-verification', 'resendVerificationEmail');

    // Password routes
    Route::post('change/password', 'changePassword')->middleware('auth:sanctum');
    Route::post('forgot-password', 'forgotPassword');
    Route::post('verify/reset-code', 'verifyResetCode');
    Route::post('reset-password', 'resetPassword');
});


// Authenticated Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    // Card Routes
    Route::controller(CardController::class)->prefix('cards')->group(function () {
        Route::post('/', 'getDeckCards');
        Route::post('/create', 'store');
        Route::get('/{card}', 'show');
        Route::post('/edit/{card}', 'update');
        Route::post('/delete/{card}', 'destroy');
        // Spaced Repetition Endpoints
        Route::post('/{card}/review', 'processReview');
        Route::post('/{card}/reset', 'resetCard');
        Route::post('/to-learn', 'cardsToLearn');
        Route::post('/search', 'search');
        Route::post('/stats', 'getCardStats');
    });
    Route::controller(MaterialController::class)->prefix('materials')->group(function () {
        Route::post('/', 'getMaterials');
        Route::get('/video/{material}', 'getVideo');
        Route::get('/article/{material}', 'getArticle');
        Route::get('/deck/{material}', 'getDeck');

        Route::post('/last-opened', 'getLastOpened');
        Route::post('/last-opened/create', 'create');
        Route::post('/rate/{materialId}', 'rate');

    });
    Route::post('choose-languages', [LanguageController::class, 'chooseLanguages']);
    Route::post('add-language', [LanguageController::class, 'addLanguage']);
    Route::get('languages', [LanguageController::class, 'languages']);
    Route::get('learning-languages', [LanguageController::class, 'learningLanguages']);
    // Get Materials
    // Search Videos on Youtube
    Route::post('youtube/search', [MaterialController::class, 'searchYoutubeVideo']);
});

// Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
//     ->middleware(['signed'])
//     ->name('verification.verify');

// Route::post('/email/resend', [VerificationController::class, 'resend'])
//     ->middleware(['auth:sanctum', 'throttle:3,1']);

// // Password reset routes
// Route::controller(PasswordResetController::class)->group(function () {
//     Route::post('forgot-password', 'sendResetLinkEmail');
//     Route::post('reset-password', 'reset');
// });
Route::post('destroy/user', [AuthController::class, 'destroyUser']);
Route::post('translate', [TranslatorController::class, 'translate']);
