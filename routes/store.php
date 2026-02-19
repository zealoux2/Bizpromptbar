<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Store\StoreHome;
use App\Livewire\Store\Checkout;
use App\Livewire\Store\YourOrder;
use App\Http\Controllers\StoreEntryController;


Route::domain('{barSubdomain}.' . env('APP_DOMAIN'))->group(function () {

    // Staff/Table QR entry → controller
    Route::get('/staff/{id}', [StoreEntryController::class, 'staffEntry'])
        ->name('store.staff-link')->middleware('throttle:10,1');

    Route::get('/table/{code}', [StoreEntryController::class, 'tableEntry'])
        ->name('store.table-link');

    // Visit page → Livewire
    Route::get('/visit/{token}', StoreHome::class)
        ->name('store.visit');

    Route::get('/visit/{token}/checkout', Checkout::class)
        ->name('store.checkout');

    Route::get('/visit/{token}/your-order', YourOrder::class)
        ->name('store.your-order');

});

