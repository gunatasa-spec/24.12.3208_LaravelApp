<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PartnerController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminTransactionsController;
use App\Http\Controllers\Admin\EventController as AdminEventResourceController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index']);

Route::get('/event-detail', [EventController::class, 'show']);

Route::get('/checkout', [EventController::class, 'checkout']);

Route::get('/ticket', [TicketController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Partner CRUD Routes
|--------------------------------------------------------------------------
*/

Route::get('/admin/partners', [PartnerController::class, 'index'])
    ->name('partners.index');

Route::get('/admin/partners/create', [PartnerController::class, 'create'])
    ->name('partners.create');

Route::post('/admin/partners/store', [PartnerController::class, 'store'])
    ->name('partners.store');

Route::get('/admin/partners/{id}/edit', [PartnerController::class, 'edit'])
    ->name('partners.edit');

Route::put('/admin/partners/{id}', [PartnerController::class, 'update'])
    ->name('partners.update');

Route::delete('/admin/partners/{id}', [PartnerController::class, 'destroy'])
    ->name('partners.destroy');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/events', [AdminEventController::class, 'index'])
        ->name('events.index');

    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::get('/transactions', [AdminTransactionsController::class, 'index'])
        ->name('transactions.index');

    /*
    |--------------------------------------------------------------------------
    | Resource Controller (CRUD)
    |--------------------------------------------------------------------------
    */

    Route::resource('events', AdminEventResourceController::class);
});