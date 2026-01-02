<?php
@ini_set('display_errors', 1);
@ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<pre>Step 1: Starting index.php</pre>";

session_start();

$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die("<pre>❌ vendor/autoload.php not found at: $autoloadPath</pre>");
} else {
    echo "<pre>✅ Autoload file found, including...</pre>";
    require_once $autoloadPath;
    echo "<pre>✅ Autoload included successfully.</pre>";
}

echo "<pre>Step 2: Creating controllers...</pre>";

$controllerFront = new \GRH56\Controllers\ControllerFront();
$controllerUser  = new \GRH56\Controllers\ControllerUser();

echo "<pre>✅ Controllers created successfully.</pre>";

$controllerFront->home();
echo "<pre>✅ Home controller executed.</pre>";
