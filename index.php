<?php
// 1. CONFIGURATION ET ENVIRONNEMENT
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ROOT', __DIR__);

// 2. BASE URL (Détection robuste)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
define('BASE_URL', $protocol . '://' . $host . '/bulletin/');

// 3. AUTOLOADER (Efficace et silencieux)
spl_autoload_register(function ($class) {
    $folders = ['core', 'controllers', 'models'];
    foreach ($folders as $folder) {
        $path = ROOT . '/' . $folder . '/' . $class . '.php';
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// 4. ROUTAGE (Nettoyage précis des segments)
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = str_replace('/bulletin/', '', $request_uri); 
$chunks = array_values(array_filter(explode('/', trim($url, '/'))));

// Cas par défaut : si rien n'est demandé, redirection vers auth/login
if (empty($chunks)) {
    header('Location: ' . BASE_URL . 'auth/login');
    exit;
}

// 5. CONSTRUCTION DU CONTROLLER ET ACTION
$controllerName = ucfirst(strtolower($chunks[0])) . 'Controller';
$actionName = $chunks[1] ?? 'index';
$params = array_slice($chunks, 2);

// 6. SÉCURITÉ : Vérification session sauf pour AuthController
if (!isset($_SESSION['user_id']) && $controllerName !== 'AuthController') {
    header('Location: ' . BASE_URL . 'auth/login');
    exit;
}

// 7. EXÉCUTION SÉCURISÉE (Avec message de débogage pour toi)
if (class_exists($controllerName)) {
    $controllerInstance = new $controllerName();
    
    if (method_exists($controllerInstance, $actionName)) {
        // Exécution de la méthode avec ses arguments
        call_user_func_array([$controllerInstance, $actionName], $params);
    } else {
        // En cas de 404 sur une méthode
        header("HTTP/1.0 404 Not Found");
        die("<h1>404</h1><p>L'action <strong>$actionName</strong> est introuvable dans <strong>$controllerName</strong>.</p><a href='".BASE_URL."admin/structures'>Retour aux structures</a>");
    }
} else {
    // En cas de 404 sur un contrôleur
    header("HTTP/1.0 404 Not Found");
    die("<h1>404</h1><p>Le contrôleur <strong>$controllerName</strong> est introuvable.</p>");
}