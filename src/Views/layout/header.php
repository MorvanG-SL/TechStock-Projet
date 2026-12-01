<?php
$currentAction = $_GET['action'] ?? 'home';$pageTitles = [
    'home'      => 'Tableau de bord',
    'computers' => 'Inventaire des équipements',
    'show'      => 'Détails de l’équipement',
    'inventory' => 'Catalogue des logiciels',
];
$pageTitle = $pageTitles[$currentAction] ?? 'TechStock';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle); ?> — TechStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/html/Projet_TechStock/public/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg app-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/html/Projet_TechStock/public/index.php?action=home">
                <span class="brand-icon">
                    <i class="bi bi-hdd-rack-fill"></i>
                </span>
                <span class="brand-text">TechStock</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto ms-lg-4 gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentAction === 'home' ? 'active' : '' ?>" 
                           href="/html/Projet_TechStock/public/index.php?action=home">
                            <i class="bi bi-pie-chart-fill me-1"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($currentAction, ['computers', 'show']) ? 'active' : '' ?>" 
                           href="/html/Projet_TechStock/public/index.php?action=computers">
                            <i class="bi bi-display me-1"></i> Tous les ordinateurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentAction === 'inventory' ? 'active' : '' ?>" 
                           href="/html/Projet_TechStock/public/index.php?action=inventory">
                            <i class="bi bi-box-seam me-1"></i> Inventaire
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    <span class="status-pill">
                        <span class="status-dot"></span>
                        <?= htmlspecialchars($_SESSION['user']['username'] ?? 'Admin'); ?>
                    </span>
                    <a href="/html/Projet_TechStock/public/index.php?action=logout" 
                       class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container flex-grow-1 py-4">