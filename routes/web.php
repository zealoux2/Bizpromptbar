<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

use Illuminate\Http\Request;

use App\Livewire\Owner\Dashboard;

use App\Livewire\Owner\ProductDetails;
use App\Livewire\Owner\CategoryManagement;
use App\Livewire\Owner\AddProduct;
use App\Livewire\Owner\EditProduct;

use App\Livewire\Owner\StaffManagement;

use App\Livewire\Owner\TableQrManagement;

use App\Livewire\Owner\StaffQrManagement;
use App\Livewire\Owner\PendingOrder;
use App\Livewire\Owner\StockRecord;


use App\Livewire\StaffFolder\Login;
use App\Livewire\StaffFolder\StaffDashboard;


use App\Livewire\Store\StoreHome;
use App\Livewire\Store\Checkout;


Route::domain(env('APP_DOMAIN'))->group(function () {
    Route::get('/', fn () => view('welcome'))->name('home');


    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', Dashboard::class)->name('dashboard');
        

        //PRODUCT MANAGEMENT ROUTES
        Route::get('/product_details', ProductDetails::class)->name('dashboard.product-details');
        Route::get('/category_management', CategoryManagement::class)->name('dashboard.category_management');
        Route::get('/add_product', AddProduct::class)->name('dashboard.add-product');
        Route::get('/edit_product_details/{id}', EditProduct::class)->name('dashboard.edit_product_details');


        //STAFF MANAGEMENT ROUTES
        Route::get('/staff_management', StaffManagement::class)->name('dashboard.staff-management');
        
        //QRCODE MANAGEMENT ROUTES
        Route::get('/table_qrcode', TableQrManagement::class)->name('dashboard.table_qrcode');
        Route::get('/staff_qrcode', StaffQrManagement::class)->name('dashboard.staff_qrcode');
        

        // Route for Stock Keeper (if needed in future)
        Route::get('/pending_order', PendingOrder::class)->name('dashboard.pending_order');
        Route::get('/stock_record', StockRecord::class)->name('dashboard.stock-record');
    });

});


Route::domain('{barSubdomain}.' . env('APP_DOMAIN'))->group(function () {
    Route::get('/', StoreHome::class)->name('store.home');
    
    // Staff link route
    Route::get('/staff/{id}', StoreHome::class)->name('store.staff-link');

    // Table QR
    Route::get('/table/{code}', StoreHome::class)->name('store.table-link');


    Route::get('/checkout', Checkout::class)->name('store.checkout');
});

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

require __DIR__.'/auth.php';
