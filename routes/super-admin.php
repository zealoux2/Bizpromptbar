<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\SuperAdmin\Login;
use App\Livewire\SuperAdmin\Dashboard;
use App\Livewire\SuperAdmin\ProductTemplates\Index as ProductTemplateIndex;
use App\Livewire\SuperAdmin\ProductTemplateCategories\Index as ProductTemplateCategoryIndex;

Route::middleware('web')->prefix('super-admin')->name('superadmin.')->group(function () {
    // Login route
    Route::get('/login', [Login::class, '__invoke'])->middleware('superadmin.guest')->name('login');

    // Dashboard route
    Route::get('/dashboard', [Dashboard::class, '__invoke'])->middleware('auth:super_admin')->name('dashboard');

    // Product Templates route
    Route::get('/product-templates', ProductTemplateIndex::class, '__invoke')
        ->middleware('auth:super_admin')
        ->name('product-templates.index');

    // Product Templates Categories route
    Route::get('/product-template-categories', ProductTemplateCategoryIndex::class, '__invoke')
        ->middleware('auth:super_admin')
        ->name('product-templates-categories.index');

    // Logout route
    Route::post('/logout', function () {
        Auth::guard('super_admin')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('superadmin.login');
    })->middleware('auth:super_admin')->name('logout');
});

