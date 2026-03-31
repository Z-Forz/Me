<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'user.home')->name('home');
Route::view('/about', 'user.about');
Route::view('/projects', 'user.projects');
Route::view('/contact', 'user.contact');

Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'admin.dashboard');
    Route::view('/admin/projects', 'admin.projects.index');
});

Route::middleware(['auth'])->group(function () {

    Route::view('/admin/projects', 'admin.projects.index');

    Route::get('/admin/projects/create', function () {
        return view('admin.projects.create');
    });

    Route::get('/admin/projects/edit/{id}', function ($id) {
        return view('admin.projects.edit', compact('id'));
    });

});

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::view('/', 'user.home');
Route::view('/about', 'user.about');
Route::view('/projects', 'user.projects');
Route::view('/contact', 'user.contact');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

    Route::view('/admin/projects', 'admin.projects.index');
    
});

require __DIR__.'/settings.php';
