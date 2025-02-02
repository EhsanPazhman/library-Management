<?php
use Core\Route;
Route::get('/', 'HomeController@index');
Route::get('/login', 'AuthController@login');
Route::add(['get', 'post'],'/register', 'AuthController@register');
