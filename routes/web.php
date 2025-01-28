<?php
use Core\Route;
Route::get('/null');
Route::get('/a');
Route::add(['get', 'post'],'/a', function(){
    echo "welcone";
});