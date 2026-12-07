<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::frontend.extensiondirectory')->name('directory.index');

Route::middleware(['auth'])->group(function () {

    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('/admin/dashboard','pages::admin.dashboard')->name('admin.dashbboard');
    Route::livewire('/admin/extensions', 'pages::admin.extensions')->name('admin.extensions');
    Route::livewire('/admin/departments', 'pages::admin.departments')->name('admin.departments');
    Route::livewire('/admin/staff', 'pages::admin.staff')->name('admin.staff');
});

require __DIR__ . '/settings.php';
