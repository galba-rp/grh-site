<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$autoloadPath = __DIR__ . '/vendor/autoload.php';
require_once $autoloadPath;

$controllerFront = new \GRH56\Controllers\ControllerFront();
$controllerUser  = new \GRH56\Controllers\ControllerUser();

$action = $_GET['action'] ?? 'home';
$action = trim($action, '/');

if (method_exists($controllerFront, $action)) {
    $controllerFront->$action();
} else {
    http_response_code(404);
    require 'views/404.php';
}
