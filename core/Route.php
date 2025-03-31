<?php

namespace Core;

class Route {
    private static $routes = [];
    private static $groups = [];

    public static function add($methods, $uri, $action = null) {
        $methods = is_array($methods) ? $methods : [$methods];
        
        $currentUri = $uri;
        $currentAction = $action;
        
        // Process groups in reverse order
        foreach (array_reverse(self::$groups) as $group) {
            if (isset($group['prefix'])) {
                $currentUri = trim($group['prefix'], '/') . '/' . trim($currentUri, '/');
            }
            if (isset($group['namespace']) && is_string($currentAction)) {
                $currentAction = $group['namespace'] . '\\' . $currentAction;
            }
        }
        
        $currentUri = '/' . trim($currentUri, '/');
        
        self::$routes[] = [
            'methods' => $methods,
            'uri' => $currentUri,
            'action' => $currentAction,
        ];
    }

    public static function group($options, $callback) {
        // افزودن گروه به پشته
        self::$groups[] = $options;
        // اجرای کلوژر برای تعریف روتهای داخل گروه
        $callback();
        // حذف گروه از پشته پس از اتمام
        array_pop(self::$groups);
    }

    // بقیه متدها (get, post, ...) بدون تغییر
    public static function get($uri, $action = null) {
        self::add('get', $uri, $action);
    }

    public static function post($uri, $action = null) {
        self::add('post', $uri, $action);
    }
    public static function delete($uri, $action = null) {
        self::add('delete', $uri, $action);
    }

    // ...
    
    public static function routes() {
        return self::$routes;
    }
}