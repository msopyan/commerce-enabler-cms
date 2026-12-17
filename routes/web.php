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

    Route::livewire('/articles/trash', 'articles.trash')
        ->middleware('role:super_admin,admin')
        ->name('articles.trash');

    Route::livewire('/articles/create', 'articles.create')
        ->middleware('role:super_admin,admin')
        ->name('articles.create');

    Route::livewire('/articles/{article}/edit', 'articles.edit')
        ->middleware('role:super_admin,admin')
        ->name('articles.edit');
    
    Route::livewire('/categories', 'categories.index')
    ->middleware('role:super_admin,admin')
    ->name('categories.index');
});

require __DIR__.'/settings.php';
