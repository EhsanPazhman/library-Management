<?php
namespace App\Helpers;
class Url{
    private static $baseUrl = 'http://projects/9_project-Library/';
    public static function assets($uri){
        return self::$baseUrl . 'public/assets/' . $uri;
    }
}
