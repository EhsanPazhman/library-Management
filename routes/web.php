<?php

use Core\Route;

Route::get('/null');
Route::add(['get', 'post'], '/a', function () {
    echo "welcome";
});
Route::post('/b', function () {
    echo "save ok";
});
Route::put('/c', ['controller', 'method']);
Route::get('/d', 'controller@method');
