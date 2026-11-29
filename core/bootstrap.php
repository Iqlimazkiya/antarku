<?php
define('ROOT', dirname(__DIR__, 2));
define('APP_PATH', ROOT . '/app');
$GLOBALS['config'] = require ROOT . '/config/config.php';
date_default_timezone_set($GLOBALS['config']['app']['timezone']);

// Base URL otomatis (mendukung /antarku, /antarku/public, atau root domain)
$dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if (substr($dir, -7) === '/public') {
    $dir = substr($dir, 0, -7);
}
define('BASE_URL', $dir);

spl_autoload_register(function ($class) {
    foreach (['core', 'controllers', 'models'] as $folder) {
        $file = APP_PATH . "/$folder/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require APP_PATH . '/core/helpers.php';

ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
session_name('antarku_sess');
session_start();
