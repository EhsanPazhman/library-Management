<?php
use Core\Route;
Route::get('/', 'HomeController@index');
Route::get('/dashboard', 'AdminController@admin');
Route::get('/members', 'AdminController@members');
Route::get('/books', 'AdminController@books');
Route::get('/categories', 'AdminController@categories');
Route::get('/logout', 'AuthController@logout');
Route::add(['get', 'post'],'/register', 'AuthController@register');
Route::add(['get', 'post'],'/login', 'AuthController@login');
