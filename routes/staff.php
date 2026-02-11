<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\StaffFolder\Login;
use App\Livewire\StaffFolder\StaffDashboard;

Route::middleware('web')->prefix('staff')->name('staff.')->group(function () {

    Route::get('/login', Login::class)->middleware('staff.guest')->name('login');

    Route::get('/dashboard', StaffDashboard::class)->middleware('auth:staff')->name('staff-dashboard');

});
