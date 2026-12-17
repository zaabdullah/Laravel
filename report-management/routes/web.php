<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::middleware('report-role:submitter')->group(function (): void {
        Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
        Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    });

    Route::get('/reports/{report}/print', [ReportController::class, 'print'])->name('reports.print');
    Route::get('/reports/{report}/attachments/{attachment}', [ReportController::class, 'downloadAttachment'])
        ->name('reports.attachments.download');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');

    Route::middleware('report-role:submitter')->group(function (): void {
        Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
        Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
        Route::post('/reports/{report}/submit', [ReportController::class, 'submit'])->name('reports.submit');
        Route::delete('/reports/{report}/attachments/{attachment}', [ReportController::class, 'destroyAttachment'])
            ->name('reports.attachments.destroy');
    });

    Route::post('/reports/{report}/review', [ReportController::class, 'review'])
        ->middleware('report-role:reviewer,admin')
        ->name('reports.review');
});
