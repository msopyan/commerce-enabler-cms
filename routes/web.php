<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')
        ->middleware('role:super_admin,admin,sales')
        ->name('dashboard');
        
    Route::livewire('/articles', 'articles.index')
        ->middleware('role:super_admin,admin')
        ->name('articles.index');
});

require __DIR__.'/settings.php';