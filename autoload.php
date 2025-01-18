<?php
function autoload($path){
    $pathFile = __DIR__ . "/$path.php";
    var_dump($pathFile);
    if (file_exists($pathFile)){
        include $pathFile;
    }else{
        echo "File does not exist\n";
    }
}
spl_autoload_register('autoload');