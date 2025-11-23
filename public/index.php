<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<?php
require_once "../app/autoload.php";

// Base path
$basePath = dirname($_SERVER['SCRIPT_NAME']);
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$cleanUri = str_replace($basePath, "", $uri);
$cleanUri = trim($cleanUri, "/");

$parts = explode("/", $cleanUri);

// Controller & method
$controller = $parts[0] ?: "home";
$controllerName = ucfirst($controller) . "Controller";
$method = $parts[1] ?? "index";
$param  = $parts[2] ?? null;

$controllerFile = "../app/controllers/$controllerName.php";

if (!file_exists($controllerFile)) {
    http_response_code(404);
    require "../app/views/errors/404.php";
    exit;
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    http_response_code(404);
    require "../app/views/errors/404.php";
    exit;
}

$controllerObject = new $controllerName();

if (!method_exists($controllerObject, $method)) {
    http_response_code(404);
    require "../app/views/errors/404.php";
    exit;
}

if ($param !== null) {
    $controllerObject->$method($param);
} else {
    $controllerObject->$method();
}
