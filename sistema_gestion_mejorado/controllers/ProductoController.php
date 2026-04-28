<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../helpers/Funciones.php';

class ProductoController
{
    private Producto $modelo;

    public function __construct()
    {
        $this->modelo = new Producto();
    }

    public function listar(): void
    {
        requerirAutenticacion();
        $busqueda = $_GET['busqueda'] ?? '';
        $estado = $_GET['estado'] ?? '';
        $productos = $this->modelo->listar($busqueda, $estado);
        require_once __DIR__ . '/../views/productos/index.php';
    }

    public function ver(): void
    {
        requerirAutenticacion();
        $id = (int)($_GET['id'] ?? 0);
        $producto = $this->modelo->obtener($id);

        if (!$producto) {
            redirigir('index.php?controlador=producto&accion=listar');
        }

        require_once __DIR__ . '/../views/productos/ver.php';
    }

    public function crear(): void
    {
        requerirAutenticacion();
        $error = '';
        $datos = ['nombre' => '', 'descripcion' => '', 'precio' => '', 'stock' => '', 'estado' => 'activo'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre' => trim($_POST['nombre'] ?? ''),
                'descripcion' => trim($_POST['descripcion'] ?? ''),
                'precio' => (float)($_POST['precio'] ?? 0),
                'stock' => (int)($_POST['stock'] ?? 0),
                'estado' => $_POST['estado'] ?? 'activo'
            ];

            if (empty($datos['nombre'])) {
                $error = "El nombre es obligatorio.";
            } elseif ($datos['precio'] < 0 || $datos['stock'] < 0) {
                $error = "Precio y Stock no pueden ser negativos.";
            } else {
                if ($this->modelo->crear($datos)) {
                    $_SESSION['exito'] = "Producto creado correctamente.";
                    redirigir('index.php?controlador=producto&accion=listar');
                }
            }
        }
        require_once __DIR__ . '/../views/productos/crear.php';
    }

    public function editar(): void {
        requerirAutenticacion();
        $id = (int)($_GET['id'] ?? 0);
        $error = '';
        $producto = $this->modelo->obtener($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre' => trim($_POST['nombre'] ?? ''),
                'descripcion' => trim($_POST['descripcion'] ?? ''),
                'precio' => (float)($_POST['precio'] ?? 0),
                'stock' => (int)($_POST['stock'] ?? 0),
                'estado' => $_POST['estado'] ?? 'activo'
            ];

            // VALIDACIÓN DE SEGURIDAD (Backend)
            if (empty($datos['nombre'])) {
                $error = "El nombre es obligatorio.";
            } elseif ($datos['precio'] < 0) {
                $error = "El precio no puede ser negativo.";
            } elseif ($datos['stock'] < 0) {
                $error = "El stock no puede ser negativo.";
            } else {
                if ($this->modelo->actualizar($id, $datos)) {
                    $_SESSION['exito'] = "Producto actualizado.";
                    redirigir('index.php?controlador=producto&accion=listar');
                }
            }
        }
        require_once __DIR__ . '/../views/productos/editar.php';
    }

    public function eliminar(): void
    {
        requerirAutenticacion();
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->modelo->eliminar($id);
            $_SESSION['exito'] = "Producto eliminado.";
        }
        redirigir('index.php?controlador=producto&accion=listar');
    }
}