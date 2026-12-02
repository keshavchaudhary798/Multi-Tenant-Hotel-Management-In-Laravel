<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return view('welcome');
        });

        Route::get('/dashboard', [\App\Http\Controllers\Central\DashboardController::class, 'index'])
            ->middleware(['auth', 'verified', 'role:SuperAdmin'])
            ->name('dashboard');

        Route::middleware(['auth', 'role:SuperAdmin'])->group(function () {
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
            
            // AI Chat with rate limiting (10 requests per minute per user)
            Route::post('/ai-chat', [\App\Http\Controllers\AiChatController::class, 'chat'])
                ->middleware('throttle:10,1')
                ->name('ai.chat');


            // Central Tenant Management
            Route::prefix('central')->name('central.')->group(function () {
                Route::resource('tenants', \App\Http\Controllers\Central\TenantController::class);
                Route::get('/tenants/{tenant}/impersonate', [\App\Http\Controllers\Central\TenantController::class, 'impersonate'])->name('tenants.impersonate');
                
                // Global Staff Management
                Route::get('/staff', [\App\Http\Controllers\Central\StaffController::class, 'index'])->name('staff.index');
                Route::get('/staff/{tenant}', [\App\Http\Controllers\Central\StaffController::class, 'show'])->name('staff.show');
                Route::post('/staff/{tenant}', [\App\Http\Controllers\Central\StaffController::class, 'store'])->name('staff.store');
            });
        });

        require __DIR__.'/auth.php';
    });
}
