<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminDocumentController;
use App\Http\Controllers\QRCodeController;

Route::get('/', function () {
    return redirect('/login');
});

// Routes d'authentification
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Routes admin protégées
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/dossiers', [AdminController::class, 'dossiers'])->name('admin.dossiers');
    Route::get('/documents-generator', [AdminDocumentController::class, 'index'])->name('admin.documents.generator');
    
    // Routes génération documents
    Route::post('/documents/generate/naissance', [AdminDocumentController::class, 'generateActeNaissance']);
    Route::post('/documents/generate/mariage', [AdminDocumentController::class, 'generateActeMariage']);
    Route::post('/documents/generate/deces', [AdminDocumentController::class, 'generateActeDeces']);
    Route::post('/documents/generate/nationalite', [AdminDocumentController::class, 'generateCertificatNationalite']);
    Route::post('/admin/documents/generator/submit', [AdminDocumentController::class, 'submitDocument'])->name('admin.documents.generator.submit');
    
    // Routes QR codes
    Route::get('/documents/verify/{reference}', [QRCodeController::class, 'verify'])->name('documents.verify');
    Route::get('/qrcode/generate/{dossier}', [QRCodeController::class, 'generate'])->name('qrcode.generate');
    
    // Routes dossiers
    Route::get('/admin/dossiers/create', [AdminController::class, 'createDossier'])->name('admin.dossiers.create');
    Route::post('/admin/dossiers', [AdminController::class, 'storeDossier'])->name('admin.dossiers.store');
    Route::get('/admin/dossiers/{id}/edit', [AdminController::class, 'editDossier'])->name('admin.dossiers.edit');
    Route::put('/admin/dossiers/{id}', [AdminController::class, 'updateDossier'])->name('admin.dossiers.update');
    Route::delete('/admin/dossiers/{id}', [AdminController::class, 'deleteDossier'])->name('admin.dossiers.delete');
    
    // Autres routes admin
    Route::get('/admin/reports', function() { return view('admin.reports'); })->name('admin.reports');
    Route::get('/admin/users', function() { return view('admin.users'); })->name('admin.users');
    Route::get('/admin/settings', function() { return view('admin.settings'); })->name('admin.settings');
    Route::get('/admin/logs', function() { return view('admin.logs'); })->name('admin.logs');
    Route::get('/admin/document-list', function () { return view('admin.document-list'); })->name('admin.document-list');
});
