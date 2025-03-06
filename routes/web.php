<?php
use Core\Route;
Route::get('/', 'HomeController@index');
Route::get('/dashboard', 'Admin\DashboardController@index');
Route::get('/dashboard/members', 'Admin\MembersController@index');
Route::get('/dashboard/books', 'Admin\BooksController@index');
Route::get('/dashboard/categories', 'Admin\CategoriesController@index');
Route::get('/logout', 'AuthController@logout');


Route::post('/dashboard/add-member', 'Admin\MembersController@addMember');
Route::post('/dashboard/edit-member', 'Admin\MembersController@editMember');

Route::post('/dashboard/add-category', 'Admin\CategoriesController@addCategory');
Route::post('/dashboard/edit-category', 'Admin\CategoriesController@editCategory');

Route::post('/dashboard/add-book', 'Admin\BooksController@addBook');
Route::post('/dashboard/edit-book', 'Admin\BooksController@editBook');


Route::add(['get', 'post'],'/register', 'AuthController@register');
Route::add(['get', 'post'],'/login', 'AuthController@login');
