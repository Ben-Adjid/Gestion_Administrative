<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DossierController;
use App\Http\Controllers\Api\ActeController;
use App\Http\Controllers\Api\DemandeController;
use App\Http\Controllers\DocumentController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('me', [AuthController::class, 'me'])->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('dossiers', DossierController::class);
    Route::apiResource('actes', ActeController::class);
    Route::apiResource('demandes', DemandeController::class);
    
    Route::prefix('dossiers/{dossier}')->group(function () {
        Route::get('documents', [DossierController::class, 'documents']);
        Route::post('documents', [DossierController::class, 'uploadDocument']);
        Route::get('acte', [ActeController::class, 'showByDossier']);
        Route::post('acte', [ActeController::class, 'generate']);
    });
    
    Route::prefix('admin')->middleware('role:admin,agent')->group(function () {
        Route::get('statistics', [DossierController::class, 'statistics']);
        Route::get('dossiers/pending', [DossierController::class, 'pending']);
        Route::post('dossiers/{dossier}/approve', [DossierController::class, 'approve']);
        Route::post('dossiers/{dossier}/reject', [DossierController::class, 'reject']);
    });
    
    // Document routes
    Route::prefix('documents')->group(function () {
        Route::get('/', [DocumentController::class, 'index']);
        Route::post('upload', [DocumentController::class, 'upload']);
        Route::get('{document}/download', [DocumentController::class, 'download']);
        Route::delete('{document}', [DocumentController::class, 'destroy']);
    });
});
