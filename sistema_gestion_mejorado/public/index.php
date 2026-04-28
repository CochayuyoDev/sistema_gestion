<?php

declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/Database.php';

require_once __DIR__ . '/../helpers/Funciones.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/DashboardController.php';
require_once __DIR__ . '/../controllers/ProductoController.php';

$controlador = $_GET['controlador'] ?? 'auth';
$accion = $_GET['accion'] ?? 'login';

switch ($controlador) {
    case 'auth':
        $ctrl = new AuthController();
        if (method_exists($ctrl, $accion)) {
            $ctrl->$accion();
        } else {
            $ctrl->login();
        }
        break;

    case 'dashboard':
        $ctrl = new DashboardController();
        if (method_exists($ctrl, $accion)) {
            $ctrl->$accion();
        } else {
            $ctrl->inicio();
        }
        break;

    case 'producto':
        $ctrl = new ProductoController();
        if (method_exists($ctrl, $accion)) {
            $ctrl->$accion();
        } else {
            $ctrl->listar();
        }
        break;

    default:
        $ctrl = new AuthController();
        $ctrl->login();
        break;
}
