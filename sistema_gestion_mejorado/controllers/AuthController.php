<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../helpers/Funciones.php';

class AuthController
{
    private Usuario $modelo;

    public function __construct()
    {
        $this->modelo = new Usuario();
    }

    public function login(): void
    {
        $error = $_SESSION['error_login'] ?? '';
        unset($_SESSION['error_login']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
            $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';

            if (empty($correo) || empty($contrasena)) {
                $error = 'El correo y la contraseña son obligatorios.';
            } else {
                $usuario = $this->modelo->buscarPorCorreo($correo);

                if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = (int)$usuario['id'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    $_SESSION['usuario_correo'] = $usuario['correo'];
                    redirigir('index.php?controlador=dashboard&accion=inicio');
                    exit;
                } else {
                    $error = 'Credenciales incorrectas. Verifica tu correo y contraseña.';
                }
            }
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Strict'
            ]);
        }
        session_destroy();
        redirigir('index.php?controlador=auth&accion=login');
    }
}
