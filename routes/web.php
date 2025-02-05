<?php
use Core\Route;
Route::get('/', 'HomeController@index');
Route::get('/logout', 'AuthController@logout');
Route::add(['get', 'post'],'/register', 'AuthController@register');
Route::add(['get', 'post'],'/login', 'AuthController@login');
