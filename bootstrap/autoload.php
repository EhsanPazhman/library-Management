<?php
function autoload($path){
    $root = realpath(__DIR__ . "/../") . '/';
    $pathFile = $root . str_replace('\\', '/', $path) . ".php";
    var_dump($pathFile);
    if (file_exists($pathFile)){
        require_once $pathFile;
    }else{
        echo "File does not exist\n";
    }
}
spl_autoload_register('autoload');