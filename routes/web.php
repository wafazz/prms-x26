<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\Admin\PassengerController;
use App\Http\Controllers\Admin\AdminResourceController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Passenger routes
    Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
    Route::post('/resources/{resource}/use', [ResourceController::class, 'useResource'])->name('resources.use');
    Route::get('/my-usage', [ResourceController::class, 'myUsage'])->name('resources.my-usage');

    // Crew Lead admin routes
    Route::middleware('crew_lead')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('passengers', PassengerController::class);
        Route::patch('/passengers/{passenger}/membership', [PassengerController::class, 'updateMembership'])
            ->name('passengers.membership');
        Route::resource('resources', AdminResourceController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
});

require __DIR__.'/auth.php';
