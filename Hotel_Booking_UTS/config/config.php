<?php

define('BASE_PATH', dirname(__DIR__));

// AUTOLOAD YANG BENAR
spl_autoload_register(function ($class) {

    $locations = [
        BASE_PATH . '/core/',
        BASE_PATH . '/models/'
    ];

    foreach ($locations as $location) {
        $file = $location . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

date_default_timezone_set('Asia/Jakarta');
