<?php
function site_url($uri)
{
    return 'http://projects/9_project-Library/public/' . $uri;
}
function asset_url($uri)
{
    return site_url('assets/' . $uri);
}
function view($path, $data = [])
{
    extract($data);
    $path = str_replace('.','/',$path);
    $view_full_path = BASEPATH . "views/$path.php";
    include_once $view_full_path;
}