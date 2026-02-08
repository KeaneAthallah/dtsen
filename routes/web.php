<?php

use App\Http\Controllers\DataKependudukan;
use App\Http\Controllers\FamilyDataController;
use App\Http\Controllers\Map;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Put this in routes/web.php temporarily
Route::any('/debug', function () {
    dd(request()->fullUrl(), request()->path());
});


Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [FamilyDataController::class, 'index'])->name('dashboard');
    Route::get('/maintenance', function () {
        return view('maintenance');
    })->name('maintenance');
    Route::get('/map', [Map::class, 'index'])->name('map');
    Route::get('/export/family-data', [DataKependudukan::class, 'exportFamilyData'])->name('exportdata');

    Route::get('/kabupaten/{kabupaten}', [FamilyDataController::class, 'showKabupatenDetail'])
        ->name('dashboard.kabupaten.show');

    Route::get('/kabupaten/{kabupaten}/detail', [FamilyDataController::class, 'getKabupatenDetail'])
        ->name('dashboard.kabupaten.detail');

    Route::post('/family-data/import', [FamilyDataController::class, 'importCsv']);

    // PROFILE ROUTES
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // DATA KEPENDUDUKAN ROUTES
    Route::prefix('kependudukan')->name('kependudukan.')->group(function () {
        Route::get('/', [DataKependudukan::class, 'index'])->name('index');
        Route::get('/stats', [DataKependudukan::class, 'statsApi'])->name('stats');
        Route::get('/export', [DataKependudukan::class, 'export'])->name('export');
        Route::get('/clear-cache', [DataKependudukan::class, 'clearCache'])->name('clearCache');
        Route::get('/{id}', [DataKependudukan::class, 'show'])->name('show');
    });
    Route::get('/statistics', [DataKependudukan::class, 'statistics'])->name('statistics');
    Route::get('/statistics/api', [DataKependudukan::class, 'statisticsApi'])->name('statistics.api');

    // FAMILY DATA ROUTES
    Route::prefix('family-data')->group(function () {
        Route::get('/', [FamilyDataController::class, 'index']);
        Route::post('/', [FamilyDataController::class, 'store']);
        Route::get('/{id}', [FamilyDataController::class, 'show']);
        Route::put('/{id}', [FamilyDataController::class, 'update']);
        Route::delete('/{id}', [FamilyDataController::class, 'destroy']);

        // Custom routes
        Route::get('/family/{nkk}', [FamilyDataController::class, 'getByFamily']);
        Route::get('/stats/overview', [FamilyDataController::class, 'statistics']);
    });
});


require __DIR__ . '/auth.php';
