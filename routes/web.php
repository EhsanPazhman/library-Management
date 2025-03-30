<?php

use Core\Route;

// گروه اصلی برای مدیریت پیشوند و Namespace
Route::group(['prefix' => 'dashboard', 'namespace' => 'Admin'], function () {
    Route::get('/', 'DashboardController@index');
    Route::get('/members', 'MembersController@index');
    Route::get('/books', 'BooksController@index');
    Route::get('/categories', 'CategoriesController@index');
    
    Route::group(['prefix' => 'add'], function () {
        Route::post('/member', 'MembersController@addMember');
        Route::post('/category', 'CategoriesController@addCategory');
        Route::post('/book', 'BooksController@addBook');
    });
});

// روتهای خارج از گروه
Route::get('/', 'HomeController@index');
Route::add(['get', 'post'], '/register', 'AuthController@register');
Route::add(['get', 'post'], '/login', 'AuthController@login');
Route::get('/logout', 'AuthController@logout');