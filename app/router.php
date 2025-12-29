<?php
session_start();

$controller = 'users';
$action = 'showLoginForm';

if (isset($_GET['controller']) && isset($_GET['action'])) {
  if ($_GET['controller'] != '' && $_GET['action'] != '') {
    $controller = $_GET['controller'];
    $action = $_GET['action'];
  }
}

// Verificar si la sesión está activa
$requiresAuth = true;  // Asumir que la mayoría de rutas requieren login
// Excluir rutas públicas (login, register, logout)
if (($controller === 'users' && in_array($action, ['showLoginForm', 'login', 'showRegisterForm', 'register', 'logout'])) ||
    ($controller === 'pages' && $action === 'error')) {
  $requiresAuth = false;
}

if ($requiresAuth && !isset($_SESSION['user_id'])) {
  header('Location: ?controller=users&action=showLoginForm');
  exit();  // Detener la ejecución para evitar que el script continúe
}

$controllerFile = __DIR__ . '/controllers/' . ucfirst($controller) . 'Controller.php';
if (!file_exists($controllerFile)) {
  $controller = 'pages';
  $action = 'error';
} else {
  include_once ($controllerFile);
  $objController = ucfirst($controller) . 'Controller';
  if (!method_exists($objController, $action)) {
    $controller = 'pages';
    $action = 'error';
  }
}

include_once (__DIR__ . '/controllers/' . ucfirst($controller) . 'Controller.php');
$objController = ucfirst($controller) . 'Controller';
$controller = new $objController();
$controller->$action();
