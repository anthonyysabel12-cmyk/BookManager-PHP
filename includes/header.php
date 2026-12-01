<?php
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$baseUrl = preg_replace('#/(views/(tiendas|titulos)/.*|index\.php)$#', '', $scriptName);
$baseUrl = rtrim($baseUrl, '/');
$currentPath = $_SERVER['REQUEST_URI'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'BookManager - Gestión de Librería') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fc; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            padding: 0.85rem 1.25rem;
            border-radius: 0.35rem;
            margin: 0.15rem 0.75rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.18);
        }
        .sidebar-brand {
            color: #fff;
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 0.05rem;
            text-decoration: none;
        }
        .topbar {
            background-color: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.12);
        }
        .card {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.08);
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar py-3 px-0">
            <div class="text-center pb-3 mb-3 border-bottom border-light border-opacity-25">
                <a href="<?= $baseUrl ?>/index.php" class="sidebar-brand">
                    <i class="bi bi-book-half me-2"></i>BOOKMANAGER
                </a>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= str_ends_with($scriptName, '/index.php') && !str_contains($scriptName, '/views/') ? 'active' : '' ?>" 
                       href="<?= $baseUrl ?>/index.php">
                        <i class="bi bi-speedometer2 me-2"></i>Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, '/views/tiendas') ? 'active' : '' ?>" 
                       href="<?= $baseUrl ?>/views/tiendas/index.php">
                        <i class="bi bi-shop me-2"></i>Tiendas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, '/views/titulos') ? 'active' : '' ?>" 
                       href="<?= $baseUrl ?>/views/titulos/index.php">
                        <i class="bi bi-journal-bookmark me-2"></i>Títulos (Libros)
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Contenido Principal -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-0">
            <nav class="navbar topbar px-4 py-3 mb-4">
                <span class="navbar-text fw-semibold text-secondary">
                    Sistema de Gestión de Inventario y Distribución Editorial
                </span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    PHP 8 POO + PDO
                </span>
            </nav>
            <div class="container-fluid px-4 pb-5">