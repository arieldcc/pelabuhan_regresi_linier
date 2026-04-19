<?php

use App\Http\Controllers\Admin\AdminPanelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Pimpinan\PimpinanPanelController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/profil', [PublicPageController::class, 'profil'])->name('profil');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'resetPassword'])->name('password.reset.direct');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', [AdminPanelController::class, 'dashboard'])->name('dashboard');
            Route::get('/pengguna', [AdminPanelController::class, 'users'])->name('users');
            Route::get('/dataset', [AdminPanelController::class, 'dataset'])->name('dataset');
            Route::post('/dataset', [AdminPanelController::class, 'storeDataset'])->name('dataset.store');
            Route::put('/dataset/{dataset}', [AdminPanelController::class, 'updateDataset'])->name('dataset.update');
            Route::delete('/dataset/{dataset}', [AdminPanelController::class, 'destroyDataset'])->name('dataset.destroy');
            Route::get('/training', [AdminPanelController::class, 'training'])->name('training');
            Route::put('/training', [AdminPanelController::class, 'updateTraining'])->name('training.update');
            Route::get('/prediksi', [AdminPanelController::class, 'prediction'])->name('prediction');
            Route::post('/prediksi', [AdminPanelController::class, 'storePrediction'])->name('prediction.store');
            Route::get('/hasil-prediksi', [AdminPanelController::class, 'predictionResults'])->name('prediction-results');
            Route::get('/laporan', [AdminPanelController::class, 'reports'])->name('reports');
            Route::get('/laporan/cetak/{type}', [AdminPanelController::class, 'printReport'])->name('reports.print');
            Route::get('/laporan/pdf/{type}', [AdminPanelController::class, 'exportReportPdf'])->name('reports.pdf');
        });

    Route::prefix('pimpinan')
        ->name('pimpinan.')
        ->middleware('role:pimpinan')
        ->group(function () {
            Route::get('/dashboard', [PimpinanPanelController::class, 'dashboard'])->name('dashboard');
            Route::get('/laporan-ringkas', [PimpinanPanelController::class, 'summaryReport'])->name('summary-report');
            Route::get('/laporan-ringkas/cetak', [PimpinanPanelController::class, 'printSummaryReport'])->name('summary-report.print');
            Route::get('/laporan-ringkas/pdf', [PimpinanPanelController::class, 'exportSummaryReportPdf'])->name('summary-report.pdf');
            Route::get('/laporan-hasil-prediksi', [PimpinanPanelController::class, 'predictionReport'])->name('prediction-report');
            Route::get('/laporan-hasil-prediksi/cetak', [PimpinanPanelController::class, 'printPredictionReport'])->name('prediction-report.print');
            Route::get('/laporan-hasil-prediksi/pdf', [PimpinanPanelController::class, 'exportPredictionReportPdf'])->name('prediction-report.pdf');
        });
});
