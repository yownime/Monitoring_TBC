<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TbcCaseController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('dashboard.simple');
});

Route::get('/dashboard', function() { return view('dashboard.simple'); })->name('dashboard');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Management UI removed – keep only API endpoints

// API Routes for Dashboard (no authentication required)
Route::prefix('api')->group(function () {
    Route::get('/stats', [TbcCaseController::class, 'getStats'])->name('api.stats');
    Route::get('/map-data', [TbcCaseController::class, 'getMapData'])->name('api.map-data');
    Route::get('/monthly-trend', [TbcCaseController::class, 'getMonthlyTrend'])->name('api.monthly-trend');
    Route::get('/available-years', [TbcCaseController::class, 'getAvailableYears'])->name('api.available-years');
    Route::get('/forecast', [TbcCaseController::class, 'getForecast'])->name('api.forecast');
    Route::get('/cluster', [TbcCaseController::class, 'getClusters'])->name('api.cluster');
    Route::get('/recent-cases', [TbcCaseController::class, 'getRecentCases'])->name('api.recent-cases');
});

// Admin Panel (protected)

Route::middleware('auth')->group(function () {
	// Redirect /admin to /admin/management
	Route::get('/admin', function () { return redirect('/admin/management'); })->name('admin.dashboard');
	Route::get('/admin/management', [AdminController::class, 'management'])->name('admin.management');
	Route::post('/admin/management/case', [AdminController::class, 'storeCase'])->name('admin.case.store');
	Route::get('/admin/management/case/{id}/edit', [AdminController::class, 'editCase'])->name('admin.case.edit');
	Route::post('/admin/management/case/{id}', [AdminController::class, 'updateCase'])->name('admin.case.update');
	Route::post('/admin/management/case/{id}/delete', [AdminController::class, 'deleteCase'])->name('admin.case.delete');
	Route::post('/admin/management/upload', [AdminController::class, 'uploadCsv'])->name('admin.case.upload');
	Route::get('/admin/management/export', [AdminController::class, 'exportCsv'])->name('admin.case.export');
});