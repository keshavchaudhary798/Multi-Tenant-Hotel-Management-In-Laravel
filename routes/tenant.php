<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Stancl\Tenancy\Features\UserImpersonation;

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    // Impersonation Route
    Route::get('/impersonate/{token}', function ($token) {
    return UserImpersonation::makeResponse($token);
});   

    // TEMP DEBUG
    Route::get('/debug-host', function () {
        return response()->json([
            'host'       => request()->getHost(),
            'root'       => url('/'),
            'url_login'  => url('/login'),
            'route_login'=> route('login'),
            'http_host'  => request()->server('HTTP_HOST'),
        ]);
    });

    // Public routes (no auth)
    Route::get('/', [\App\Http\Controllers\Tenant\PublicController::class, 'index'])->name('hotel.welcome');
    Route::get('/book', [\App\Http\Controllers\Tenant\PublicBookingController::class, 'create'])->name('hotel.book');
    Route::post('/book', [\App\Http\Controllers\Tenant\PublicBookingController::class, 'store'])->name('hotel.book.store');

    // Gallery image serve (public — guests can view, no auth needed)
    Route::get('/gallery/{filename}', [\App\Http\Controllers\Tenant\GalleryController::class, 'show'])
         ->name('gallery.show');

    // Authenticated Tenant Routes
    Route::middleware(['auth', 'verified'])->name('tenant.')->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\Tenant\DashboardController::class, 'index'])
             ->middleware('role:Admin,Receptionist,Housekeeping,Staff')
             ->name('dashboard');

        // AI Chat with rate limiting (10 requests per minute per user)
        Route::post('/ai-chat', [\App\Http\Controllers\AiChatController::class, 'chat'])
             ->middleware('throttle:10,1')
             ->name('ai.chat');


        // Resources with automatic tenant. prefix
        Route::resource('rooms', \App\Http\Controllers\Tenant\RoomController::class)
             ->names('rooms');

        Route::resource('bookings', \App\Http\Controllers\Tenant\BookingController::class)
             ->names('bookings');

        Route::resource('guests', \App\Http\Controllers\Tenant\GuestController::class)
             ->names('guests');

        Route::resource('room-types', \App\Http\Controllers\Tenant\RoomTypeController::class)
             ->names('room-types');

        // Named routes (all prefixed with tenant.)
        Route::get('/calendar', [\App\Http\Controllers\Tenant\CalendarController::class, 'index'])
             ->name('calendar.index');

        Route::get('/calendar/events', [\App\Http\Controllers\Tenant\CalendarController::class, 'events'])
             ->name('calendar.events');

        Route::get('/invoices', [\App\Http\Controllers\Tenant\InvoiceController::class, 'index'])
             ->name('invoices.index');

        Route::get('/invoices/{invoice}', [\App\Http\Controllers\Tenant\InvoiceController::class, 'show'])
             ->name('invoices.show');

        Route::get('/invoices/{invoice}/download', [\App\Http\Controllers\Tenant\InvoiceController::class, 'download'])
             ->name('invoices.download');

        Route::post('/invoices/{invoice}/payment', [\App\Http\Controllers\Tenant\InvoiceController::class, 'updatePayment'])
             ->name('invoices.update-payment');

        Route::post('/bookings/{booking}/invoice', [\App\Http\Controllers\Tenant\InvoiceController::class, 'store'])
             ->name('bookings.invoice.store');

        Route::get('/housekeeping', [\App\Http\Controllers\Tenant\HousekeepingController::class, 'index'])
             ->name('housekeeping.index');

        Route::post('/housekeeping/rooms/{room}/status', [\App\Http\Controllers\Tenant\HousekeepingController::class, 'updateStatus'])
             ->name('housekeeping.update-status');

        Route::post('/housekeeping/rooms/{room}/task', [\App\Http\Controllers\Tenant\HousekeepingController::class, 'assignTask'])
             ->name('housekeeping.assign-task');

        Route::get('/maintenance', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'index'])
             ->name('maintenance.index');

        Route::get('/maintenance/create', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'create'])
             ->name('maintenance.create');

        // Tenant Staff Management (Admin only)
        Route::middleware('role:Admin')->group(function () {
            Route::get('/staff', [\App\Http\Controllers\Tenant\StaffController::class, 'index'])
                 ->name('staff.index');
            Route::post('/staff', [\App\Http\Controllers\Tenant\StaffController::class, 'store'])
                 ->name('staff.store');
            Route::post('/staff/{user}/reset-password', [\App\Http\Controllers\Tenant\StaffController::class, 'resetPassword'])
                 ->name('staff.reset-password');
            Route::delete('/staff/{user}', [\App\Http\Controllers\Tenant\StaffController::class, 'destroy'])
                 ->name('staff.destroy');
        });

        Route::get('/maintenance/my-tasks', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'myTasks'])
             ->name('maintenance.my-tasks')
             ->middleware('role:Admin,Receptionist,Staff,Housekeeping');

        Route::post('/maintenance', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'store'])
             ->name('maintenance.store')
             ->middleware('role:Admin,Receptionist,Staff,Housekeeping');

        Route::post('/maintenance/tickets/{ticket}/status', [\App\Http\Controllers\Tenant\MaintenanceController::class, 'updateStatus'])
             ->name('maintenance.update-status')
             ->middleware('role:Admin,Receptionist,Staff,Housekeeping');

        // Analytics (Admin Only)
        Route::middleware('role:Admin')->group(function () {
            Route::get('/analytics', [\App\Http\Controllers\Tenant\AnalyticsController::class, 'index'])
                 ->name('analytics.index');

            // Forecast model validation (backtest vs naive baseline)
            Route::get('/analytics/validation', [\App\Http\Controllers\Tenant\AnalyticsController::class, 'validateForecast'])
                 ->name('analytics.validation');
        });

        // Reports (Admin Only)
        Route::middleware('role:Admin')->group(function () {
            Route::get('/reports', [\App\Http\Controllers\Tenant\ReportController::class, 'index'])
                 ->name('reports.index');

            Route::get('/reports/export/excel', [\App\Http\Controllers\Tenant\ReportController::class, 'exportExcel'])
                 ->name('reports.export.excel');
        });

        // Gallery Management (Admin Only)
        Route::middleware('role:Admin')->group(function () {
            Route::post('/gallery', [\App\Http\Controllers\Tenant\GalleryController::class, 'store'])
                 ->name('gallery.store');
            Route::delete('/gallery/{image}', [\App\Http\Controllers\Tenant\GalleryController::class, 'destroy'])
                 ->name('gallery.destroy');
        });

    });

    require __DIR__.'/auth.php';
});