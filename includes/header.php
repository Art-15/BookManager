<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$pageTitle    = $pageTitle ?? 'Panel';
$pageSubtitle = $pageSubtitle ?? '';
$activeMenu   = $activeMenu ?? '';
$flashes      = flashes();

$iconosFlash = [
    'success' => 'bi-check-circle-fill',
    'danger'  => 'bi-exclamation-octagon-fill',
    'warning' => 'bi-exclamation-triangle-fill',
    'info'    => 'bi-info-circle-fill',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="BookManager · Sistema de gestión de librería con PHP orientado a objetos y MySQL.">
    <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
    <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('vendor/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<a class="skip-link" href="#contenido">Saltar al contenido</a>

<div class="app-shell">

    <!-- ===================== SIDEBAR ===================== -->
    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarLabel">
        <div class="offcanvas-header d-lg-none">
            <h5 class="offcanvas-title text-white" id="sidebarLabel">Menú</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar menú"></button>
        </div>

        <div class="sidebar-brand">
            <span class="brand-icon"><i class="bi bi-book-half" aria-hidden="true"></i></span>
            <span class="brand-text">
                <span class="brand-name"><strong>Book</strong>Manager</span>
                <small>Gestión de librería</small>
            </span>
        </div>

        <nav class="sidebar-nav" aria-label="Navegación principal">
            <p class="nav-heading">Principal</p>

            <a class="nav-link <?= $activeMenu === 'inicio' ? 'active' : '' ?>" href="<?= url('index.php') ?>">
                <i class="bi bi-speedometer2" aria-hidden="true"></i><span>Inicio</span>
            </a>

            <a class="nav-link <?= $activeMenu === 'tiendas' ? 'active' : '' ?>" href="<?= url('views/tiendas/index.php') ?>">
                <i class="bi bi-shop" aria-hidden="true"></i><span>Tiendas</span>
            </a>

            <a class="nav-link <?= $activeMenu === 'titulos' ? 'active' : '' ?>" href="<?= url('views/titulos/index.php') ?>">
                <i class="bi bi-journal-bookmark" aria-hidden="true"></i><span>Títulos</span>
            </a>

            <p class="nav-heading mt-4">Acciones rápidas</p>

            <a class="nav-link nav-link-muted" href="<?= url('views/tiendas/crear.php') ?>">
                <i class="bi bi-plus-square" aria-hidden="true"></i><span>Nueva tienda</span>
            </a>

            <a class="nav-link nav-link-muted" href="<?= url('views/titulos/crear.php') ?>">
                <i class="bi bi-plus-circle" aria-hidden="true"></i><span>Nuevo título</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-card">
                <i class="bi bi-database-check" aria-hidden="true"></i>
                <div>
                    <strong>MySQL + PDO</strong>
                    <span>Consultas preparadas</span>
                </div>
            </div>
            <p class="sidebar-copy">© <?= date('Y') ?> BookManager</p>
        </div>
    </aside>

    <!-- ===================== CONTENIDO ===================== -->
    <div class="main-panel">

        <header class="topbar">
            <button class="btn btn-light btn-icon d-lg-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu"
                    aria-controls="sidebarMenu" aria-label="Abrir menú">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>

            <div class="topbar-title">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Inicio</a></li>
                        <?php if ($activeMenu !== 'inicio'): ?>
                            <li class="breadcrumb-item active" aria-current="page"><?= e($pageTitle) ?></li>
                        <?php endif; ?>
                    </ol>
                </nav>
                <h1><?= e($pageTitle) ?></h1>
            </div>

            <div class="topbar-actions">
                <span class="env-pill d-none d-md-inline-flex">
                    <span class="env-dot" aria-hidden="true"></span>
                    PHP <?= e(PHP_VERSION) ?> · MySQL
                </span>
                <div class="avatar" title="Administrador" aria-hidden="true">BM</div>
            </div>
        </header>

        <main class="content" id="contenido">

            <?php if ($pageSubtitle !== ''): ?>
                <p class="page-subtitle"><?= e($pageSubtitle) ?></p>
            <?php endif; ?>

            <?php foreach ($flashes as $flash): ?>
                <?php $tipoFlash = in_array($flash['tipo'], ['success', 'danger', 'warning', 'info'], true) ? $flash['tipo'] : 'info'; ?>
                <div class="alert alert-<?= $tipoFlash ?> alert-dismissible fade show alert-auto" role="alert">
                    <i class="bi <?= $iconosFlash[$tipoFlash] ?> me-2" aria-hidden="true"></i>
                    <?= e($flash['mensaje']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endforeach; ?>
