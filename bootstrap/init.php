<?php
session_start();
define('BASE_URL', 'http://projects/');
define('BASEPATH', __DIR__ . '/../');
include BASEPATH . 'autoload.php';
include BASEPATH . 'helpers/url-helpers.php';
include BASEPATH . 'helpers/helpers.php';
use Core\Request;
$request = new Request(); 
include BASEPATH . "routes/web.php";     

