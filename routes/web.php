<?php
use Core\Route;
Route::get('/', 'HomeController@index');
Route::get('/dashboard', 'Admin\DashboardController@index');
Route::post('/dashboard/add-member', 'Admin\MembersController@addMember');
Route::add(['get', 'post'],'/dashboard/edit-member', 'Admin\MembersController@editMember');


Route::get('/dashboard/members', 'Admin\MembersController@index');
Route::get('/dashboard/books', 'Admin\BooksController@index');
Route::get('/dashboard/categories', 'Admin\CategoriesController@index');
Route::get('/logout', 'AuthController@logout');
Route::add(['get', 'post'],'/register', 'AuthController@register');
Route::add(['get', 'post'],'/login', 'AuthController@login');
