<?php
function autoload($path){
    $root = realpath(__DIR__ . "/../") . '/';
    $pathFile = $root . str_replace(['\\', 'App/'], ['/', ''], $path) . ".php";
    if (file_exists($pathFile)){
        include $pathFile;
    }else{
        echo "File does not exist\n";
    }
}
spl_autoload_register('autoload');