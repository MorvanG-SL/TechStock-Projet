<?php
session_start();

require_once __DIR__ . '/../src/Controllers/HomeController.php';
require_once __DIR__ . '/../src/Controllers/ComputerController.php';
require_once __DIR__ . '/../src/Controllers/LoginController.php';

$action = $_GET['action'] ?? 'home';

if (!isset($_SESSION['user']) && $action !== 'login') {
    header('Location: /html/Projet_TechStock/public/index.php?action=login');
    exit;
}

switch ($action) {
    case 'login':
        (new LoginController())->login();
        break;
    case 'logout':
        (new LoginController())->logout();
        break;
    case 'computers':
        (new ComputerController())->index();
        break;
    case 'show':
        (new ComputerController())->show();
        break;
    case 'inventory':
        (new ComputerController())->inventory();
        break;
    case 'home':
    default:
        (new HomeController())->index();
        break;
}