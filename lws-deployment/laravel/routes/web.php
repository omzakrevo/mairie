<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\BirthCertificateRequestController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminOfferController;
use App\Http\Controllers\Admin\AdminRequestController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes - Pages Publiques
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/a-propos', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Articles & Actualités
Route::get('/actualites', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/actualites/{article}', [ArticleController::class, 'show'])->name('articles.show');

// Offres & Appels d'offres
Route::get('/offres', [OfferController::class, 'index'])->name('offers.index');
Route::get('/offres/{offer}', [OfferController::class, 'show'])->name('offers.show');

// Demandes d'actes de naissance
Route::get('/services/extrait-naissance', [BirthCertificateRequestController::class, 'create'])->name('birth-certificate.create');
Route::post('/services/extrait-naissance', [BirthCertificateRequestController::class, 'store'])->name('birth-certificate.store');
Route::get('/services/extrait-naissance/suivi', [BirthCertificateRequestController::class, 'track'])->name('birth-certificate.track');
Route::post('/services/extrait-naissance/suivi', [BirthCertificateRequestController::class, 'checkStatus'])->name('birth-certificate.check-status');

/*
|--------------------------------------------------------------------------
| Routes d'authentification
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Routes d'administration (protégées par auth)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    
    // Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Gestion des articles
    Route::resource('articles', AdminArticleController::class);
    Route::post('articles/{article}/publish', [AdminArticleController::class, 'publish'])->name('articles.publish');
    
    // Gestion des offres
    Route::resource('offers', AdminOfferController::class);
    Route::post('offers/{offer}/publish', [AdminOfferController::class, 'publish'])->name('offers.publish');
    
    // Gestion des demandes d'actes
    Route::get('requests', [AdminRequestController::class, 'index'])->name('requests.index');
    Route::get('requests/export/csv', [AdminRequestController::class, 'exportCsv'])->name('requests.export-csv');
    Route::get('requests/{birthCertificateRequest}', [AdminRequestController::class, 'show'])->name('requests.show');
    Route::patch('requests/{birthCertificateRequest}/status', [AdminRequestController::class, 'updateStatus'])->name('requests.update-status');
    Route::get('requests/{birthCertificateRequest}/download/{index}', [AdminRequestController::class, 'download'])->name('requests.download');
    Route::post('requests/{birthCertificateRequest}/send-email', [AdminRequestController::class, 'sendEmail'])->name('requests.send-email');
    
    // Gestion des utilisateurs (Admin uniquement)
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
    });
});

