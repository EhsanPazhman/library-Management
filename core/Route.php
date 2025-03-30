<?php

namespace Core;

class Route {
    private static $routes = [];
    private static $groups = [];

    public static function add($methods, $uri, $action = null) {
        $methods = is_array($methods) ? $methods : [$methods];
        
        // اعمال تنظیمات گروههای فعال
        $currentUri = $uri;
        $currentAction = $action;
        
        foreach (self::$groups as $group) {
            // افزودن پیشوند URI
            if (isset($group['prefix'])) {
                $currentUri = trim($group['prefix'], '/') . '/' . trim($currentUri, '/');
            }
            // افزودن Namespace به کنترلر
            if (isset($group['namespace']) && is_string($currentAction)) {
                $currentAction = $group['namespace'] . '\\' . $currentAction;
            }
        }
        
        // نرمالسازی URI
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

    // ...
    
    public static function routes() {
        return self::$routes;
    }
}