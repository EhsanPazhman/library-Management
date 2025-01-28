<?php 
namespace Core;

use core\Route;

 class Router{
    private $request;
    private $routes;
    private $current_route;
    public function __construct(){
        $this->request = new Request();
        $this->routes = Route::routes();
        $this->current_route = $this->findRoute($this->request) ?? null;
    }
    public function findRoute(Request $request){
        foreach ($this->routes as $route) {
            if(!in_array($request->method(),$route['methods'])){
                continue;
            }
            if($this->regex_matched($route)){
                return $route;
            }
        }
        return null;
    }
        public function regex_matched($route){
        global $request;
        $pattern = "/^". str_replace(['/','{','}'],['\/','(?<','>[-%\w]+)'],$route['uri']) ."$/";
        $result = preg_match($pattern,$this->request->uri(),$matches);
        if(!$result){
            return false;
        }
        foreach($matches as $key => $value){
            if(!is_int($key)){
                $request->add_route_param($key,$value);
            }
        }
        return true;
    }
    public function dispatch404(){
        header("HTTP/1.0 404 Not Found");
        view('errors.404');
        die();
    }
 }