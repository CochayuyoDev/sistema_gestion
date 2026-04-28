<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../helpers/Funciones.php';

class DashboardController
{
    private Producto $modeloProducto;

    public function __construct()
    {
        $this->modeloProducto = new Producto();
    }

    public function inicio(): void
    {
        requerirAutenticacion();
        $resumen = $this->modeloProducto->resumen();
        require_once __DIR__ . '/../views/dashboard/inicio.php';
    }
}
