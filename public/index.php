<?php
// Front controller ANTARKU
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    } // server bawaan PHP: sajikan file statis
}
require __DIR__ . '/../app/core/bootstrap.php';
(new App())->run();
