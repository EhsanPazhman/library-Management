<?php

use Core\Route;
// گروه اصلی برای مدیریت پیشوند و Namespace
Route::group(['prefix' => 'dashboard', 'namespace' => 'Admin'], function () {
    Route::get('/', 'DashboardController@index');
    Route::get('/members', 'MembersController@index');
    Route::get('/borrowings', 'BorrowController@index');
    Route::get('/books', 'BooksController@index');
    Route::post('/searchBook', 'BooksController@searchBook');
    Route::get('/categories', 'CategoriesController@index');

    Route::group(['prefix' => 'add'], function () {
        Route::post('/borrow', 'BorrowController@addBorrow');
        Route::post('/member', 'MembersController@addMember');
        Route::post('/category', 'CategoriesController@addCategory');
        Route::post('/book', 'BooksController@addBook');
    });
    Route::group(['prefix' => 'edit'], function () {
        Route::post('/member', 'MembersController@editMember');
        Route::post('/category', 'CategoriesController@editCategory');
        Route::post('/book', 'BooksController@editBook');
    });
    Route::group(['prefix' => 'delete'], function () {
        Route::delete('/member/{id}', 'MembersController@deleteMember');
        Route::delete('/category/{id}', 'CategoriesController@deleteCategory');
        Route::delete('/book/{id}', 'BooksController@deleteBook');
    });
});

// روتهای خارج از گروه
Route::get('/', 'HomeController@index');
Route::add(['get', 'post'], '/register', 'AuthController@register');
Route::add(['get', 'post'], '/login', 'AuthController@login');
Route::get('/logout', 'AuthController@logout');
