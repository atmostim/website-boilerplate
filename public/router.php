<?php
// public/router.php

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$file = __DIR__ . $path;

if ($path !== "/" && file_exists($file) && !is_dir($file)){
    return false;
}

$routes = [
    "/" => "index.php",
    "/pricing" => "pricing.php",
    "/contact" => "contact.php",
    "/services" => "services.php",
    "/services/service-one" => "services/service-one.php",
    "/services/service-two" => "services/service-two.php"
];

if (isset($routes[$path])) {
    require __DIR__ . "/" . $routes[$path];
    exit;
}

http_response_code(404);
require __DIR__ . "/404.php";

?>