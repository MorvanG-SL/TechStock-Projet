<?php
session_start();

require_once __DIR__ . '/../src/Controllers/HomeController.php';
require_once __DIR__ . '/../src/Controllers/ComputerController.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';

$action = $_GET['action'] ?? 'home';

// Redirection obligatoire vers la page de connexion si non authentifié
if (!isset($_SESSION['user']) && $action !== 'login') {
    header('Location: /html/Projet_TechStock/public/index.php?action=login');
    exit;
}

switch ($action) {
    case 'login':
        (new AuthController())->login();
        break;
    case 'logout':
        (new AuthController())->logout();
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