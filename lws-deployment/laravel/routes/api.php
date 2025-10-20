<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API publique pour la soumission de demandes
Route::post('/birth-certificate-requests', [App\Http\Controllers\Api\BirthCertificateApiController::class, 'store']);
Route::get('/birth-certificate-requests/{reference}', [App\Http\Controllers\Api\BirthCertificateApiController::class, 'show']);

