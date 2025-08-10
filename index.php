<?php
require_once "controllers/AuthController.php";

$controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $controller->login();
    } elseif (isset($_POST['register'])) {
        $controller->register();
    }
}

$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'register':
        require_once "views/register.php";
        break;

    case 'dashboard';
        require_once "views/dashboard.php";
        break;
    
    case 'login':
    default:
        require_once "views/login.php";
        break;
}
?>
