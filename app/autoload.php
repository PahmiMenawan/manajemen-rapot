<?php

spl_autoload_register(function ($class) {

    $paths = [
        "../app/controllers/$class.php",
        "../app/models/$class.php",
        "../core/$class.php"
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

require_once "config.php";
require_once "../app/helpers/helpers.php";
require_once "../app/helpers/middleware.php";