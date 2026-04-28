<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titulo) ? e($titulo) : 'Sistema de Gestion' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="bg-body-tertiary">
<?php if (estaAutenticado()): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php?controlador=dashboard&accion=inicio">
            <span class="logo-icon bg-primary rounded-3 d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                <i class="bi bi-grid-1x2-fill text-white fs-6"></i>
            </span>
            <span>Gestiona<span class="text-primary">Peru</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= $controladorActivo === 'dashboard' ? 'active fw-semibold' : '' ?>" href="index.php?controlador=dashboard&accion=inicio">
                        <i class="bi bi-speedometer2 me-1"></i>Panel
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $controladorActivo === 'producto' ? 'active fw-semibold' : '' ?>" href="index.php?controlador=producto&accion=listar">
                        <i class="bi bi-box-seam me-1"></i>Productos
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold" style="width:28px;height:28px;font-size:12px;">
                            <?= strtoupper(substr($_SESSION['usuario_nombre'], 0, 1)) ?>
                        </div>
                        <span><?= e($_SESSION['usuario_nombre']) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                        <li><span class="dropdown-item-text text-muted small"><i class="bi bi-envelope me-2"></i><?= e($_SESSION['usuario_correo']) ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="index.php?controlador=auth&accion=logout">
                                <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesion
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
</nav>
<?php endif; ?>
