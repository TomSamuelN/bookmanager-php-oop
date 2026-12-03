<?php
declare(strict_types=1);

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$basePath = (strpos($scriptName, '/bookmanager/') !== false) ? '/bookmanager' : '';
$currentPage = $currentPage ?? 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'BookManager') ?> - BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
    <aside class="bg-dark text-white p-3" style="width: 240px; flex-shrink: 0;">
        <h5 class="fw-bold mb-4">BookManager</h5>
        <ul class="nav nav-pills flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link text-white <?= $currentPage === 'inicio' ? 'active bg-primary' : '' ?>"
                   href="<?= $basePath ?>/index.php">
                    Inicio
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= $currentPage === 'tiendas' ? 'active bg-primary' : '' ?>"
                   href="<?= $basePath ?>/views/tiendas/index.php">
                    Tiendas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= $currentPage === 'titulos' ? 'active bg-primary' : '' ?>"
                   href="<?= $basePath ?>/views/titulos/index.php">
                    Títulos
                </a>
            </li>
        </ul>
    </aside>

    <div class="flex-grow-1 d-flex flex-column">
        <nav class="navbar bg-white border-bottom px-4 py-3">
            <span class="navbar-brand mb-0 h6 text-secondary">
                Sistema de Gestión de Librería — dblibreria
            </span>
        </nav>
        <main class="container-fluid p-4 flex-grow-1">