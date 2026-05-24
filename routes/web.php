<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\App\BlocksController;
use App\Http\Controllers\App\UnitsController;
use App\Http\Controllers\App\ResidentsController;
use App\Http\Controllers\App\FeesController;
use App\Http\Controllers\App\ChargesController;
use App\Http\Controllers\App\ExpensesController;
use App\Http\Controllers\App\AreasController;
use App\Http\Controllers\App\ReservationsController;
use App\Http\Controllers\App\PortalController;
use App\Http\Controllers\App\AnnouncementsController;
use App\Http\Controllers\App\OccurrencesController;
use App\Http\Controllers\App\VisitorsController;
use App\Http\Controllers\App\SettingsController;
use App\Http\Controllers\App\AssembliesController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CondosController as AdminCondosController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));

// ── Super Admin ────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login',  [AdminLoginController::class, 'show'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'login'])->name('login.post');
    });
    Route::post('/logout', [AdminLoginController::class, 'logout'])->middleware('auth')->name('logout');

    Route::middleware(['auth', 'super_admin'])->group(function () {
        Route::get('/',                        [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/condos',                  [AdminCondosController::class, 'index'])->name('condos.index');
        Route::get('/condos/create',           [AdminCondosController::class, 'create'])->name('condos.create');
        Route::post('/condos',                 [AdminCondosController::class, 'store'])->name('condos.store');
        Route::get('/condos/{id}',             [AdminCondosController::class, 'show'])->name('condos.show');
        Route::patch('/condos/{id}/toggle',    [AdminCondosController::class, 'toggle'])->name('condos.toggle');
        Route::post('/condos/{id}/access',     [AdminCondosController::class, 'access'])->name('condos.access');
    });
});

// ── Per-condo routes ───────────────────────────────────────────────────────
Route::prefix('{slug}')->group(function () {

    // Auth
    Route::middleware('guest')->group(function () {
        Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
        Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    });
    Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

    // App
    Route::middleware(['auth', 'condo.role:admin,manager,resident,doorman'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Resident portal
        Route::middleware('condo.role:resident')->prefix('portal')->name('portal.')->group(function () {
            Route::get('/',          [PortalController::class, 'dashboard'])->name('dashboard');
            Route::get('/charges',   [PortalController::class, 'charges'])->name('charges');
            Route::get('/profile',   [PortalController::class, 'profile'])->name('profile');
            Route::patch('/profile', [PortalController::class, 'updateProfile'])->name('profile.update');
        });

        // Blocks (admin/manager)
        Route::middleware('condo.role:admin,manager')->prefix('blocks')->name('blocks.')->group(function () {
            Route::post('/',         [BlocksController::class, 'store'])->name('store');
            Route::patch('/{id}',    [BlocksController::class, 'update'])->name('update');
            Route::delete('/{id}',   [BlocksController::class, 'destroy'])->name('destroy');
        });

        // Units (admin/manager)
        Route::middleware('condo.role:admin,manager')->prefix('units')->name('units.')->group(function () {
            Route::get('/',          [UnitsController::class, 'index'])->name('index');
            Route::get('/create',    [UnitsController::class, 'create'])->name('create');
            Route::post('/',         [UnitsController::class, 'store'])->name('store');
            Route::get('/{id}',      [UnitsController::class, 'show'])->name('show');
            Route::patch('/{id}',    [UnitsController::class, 'update'])->name('update');
            Route::delete('/{id}',   [UnitsController::class, 'destroy'])->name('destroy');
        });

        // Residents (admin/manager)
        Route::middleware('condo.role:admin,manager')->prefix('residents')->name('residents.')->group(function () {
            Route::get('/',              [ResidentsController::class, 'index'])->name('index');
            Route::get('/create',        [ResidentsController::class, 'create'])->name('create');
            Route::post('/',             [ResidentsController::class, 'store'])->name('store');
            Route::get('/{id}',          [ResidentsController::class, 'show'])->name('show');
            Route::patch('/{id}',        [ResidentsController::class, 'update'])->name('update');
            Route::post('/{id}/assign',  [ResidentsController::class, 'assignUnit'])->name('assign-unit');
            Route::post('/{id}/remove-unit', [ResidentsController::class, 'removeFromUnit'])->name('remove-unit');
            Route::delete('/{id}',       [ResidentsController::class, 'destroy'])->name('destroy');
        });
        // Fees + Charges (admin/manager)
        Route::middleware('condo.role:admin,manager')->group(function () {
            Route::prefix('fees')->name('fees.')->group(function () {
                Route::get('/',                  [FeesController::class, 'index'])->name('index');
                Route::get('/create',            [FeesController::class, 'create'])->name('create');
                Route::post('/',                 [FeesController::class, 'store'])->name('store');
                Route::get('/{id}',              [FeesController::class, 'show'])->name('show');
                Route::post('/{id}/sync-overdue',[FeesController::class, 'syncOverdue'])->name('sync-overdue');
                Route::post('/{id}/close',       [FeesController::class, 'close'])->name('close');
                Route::post('/sync-all-overdue', [FeesController::class, 'syncAllOverdue'])->name('sync-all-overdue');
            });
            Route::prefix('charges')->name('charges.')->group(function () {
                Route::post('/{id}/mark-paid',  [ChargesController::class, 'markPaid'])->name('mark-paid');
                Route::post('/{id}/overdue',    [ChargesController::class, 'markOverdue'])->name('overdue');
                Route::post('/{id}/exempt',     [ChargesController::class, 'exempt'])->name('exempt');
                Route::post('/{id}/reopen',     [ChargesController::class, 'reopen'])->name('reopen');
            });
            Route::prefix('expenses')->name('expenses.')->group(function () {
                Route::get('/',        [ExpensesController::class, 'index'])->name('index');
                Route::post('/',       [ExpensesController::class, 'store'])->name('store');
                Route::patch('/{id}',  [ExpensesController::class, 'update'])->name('update');
                Route::delete('/{id}', [ExpensesController::class, 'destroy'])->name('destroy');
            });
        });
        // Areas (admin/manager: CRUD; all: read)
        Route::get('/areas', [AreasController::class, 'index'])->name('areas.index');
        Route::middleware('condo.role:admin,manager')->prefix('areas')->name('areas.')->group(function () {
            Route::post('/',         [AreasController::class, 'store'])->name('store');
            Route::patch('/{id}',    [AreasController::class, 'update'])->name('update');
            Route::delete('/{id}',   [AreasController::class, 'destroy'])->name('destroy');
        });

        // Reservations
        Route::prefix('reservations')->name('reservations.')->group(function () {
            Route::get('/',              [ReservationsController::class, 'index'])->name('index');
            Route::post('/',             [ReservationsController::class, 'store'])->name('store');
            Route::get('/slots',         [ReservationsController::class, 'slotsJson'])->name('slots');
            Route::post('/{id}/cancel',  [ReservationsController::class, 'cancel'])->name('cancel');
            Route::middleware('condo.role:admin,manager')->group(function () {
                Route::post('/{id}/approve', [ReservationsController::class, 'approve'])->name('approve');
                Route::post('/{id}/reject',  [ReservationsController::class, 'reject'])->name('reject');
            });
        });
        // Announcements (all can read; admin/manager can write)
        Route::get('/announcements', [AnnouncementsController::class, 'index'])->name('announcements.index');
        Route::middleware('condo.role:admin,manager')->prefix('announcements')->name('announcements.')->group(function () {
            Route::post('/',         [AnnouncementsController::class, 'store'])->name('store');
            Route::patch('/{id}',    [AnnouncementsController::class, 'update'])->name('update');
            Route::delete('/{id}',   [AnnouncementsController::class, 'destroy'])->name('destroy');
        });

        // Occurrences (all can open; admin/manager can manage)
        Route::prefix('occurrences')->name('occurrences.')->group(function () {
            Route::get('/',          [OccurrencesController::class, 'index'])->name('index');
            Route::post('/',         [OccurrencesController::class, 'store'])->name('store');
            Route::middleware('condo.role:admin,manager')->group(function () {
                Route::patch('/{id}',    [OccurrencesController::class, 'update'])->name('update');
                Route::delete('/{id}',   [OccurrencesController::class, 'destroy'])->name('destroy');
            });
        });

        // Visitors / Portaria (doorman + admin/manager)
        Route::middleware('condo.role:admin,manager,doorman')->prefix('visitors')->name('visitors.')->group(function () {
            Route::get('/',              [VisitorsController::class, 'index'])->name('index');
            Route::post('/',             [VisitorsController::class, 'store'])->name('store');
            Route::post('/{id}/checkout',[VisitorsController::class, 'checkout'])->name('checkout');
        });
        // Assemblies (all can see open/closed; admin/manager manage)
        Route::prefix('assemblies')->name('assemblies.')->group(function () {
            Route::get('/',              [AssembliesController::class, 'index'])->name('index');
            Route::get('/{id}',          [AssembliesController::class, 'show'])->name('show');
            Route::post('/{id}/vote',    [AssembliesController::class, 'vote'])->name('vote');
            Route::middleware('condo.role:admin,manager')->group(function () {
                Route::get('/create',        [AssembliesController::class, 'create'])->name('create');
                Route::post('/',             [AssembliesController::class, 'store'])->name('store');
                Route::post('/{id}/open',    [AssembliesController::class, 'open'])->name('open');
                Route::post('/{id}/close',   [AssembliesController::class, 'close'])->name('close');
                Route::delete('/{id}',       [AssembliesController::class, 'destroy'])->name('destroy');
            });
        });

        Route::middleware('condo.role:admin')->group(function () {
            Route::get('/settings',   [SettingsController::class, 'index'])->name('settings.index');
            Route::patch('/settings', [SettingsController::class, 'update'])->name('settings.update');
        });
    });
});
