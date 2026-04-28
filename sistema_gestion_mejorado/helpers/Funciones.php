<?php

declare(strict_types=1);

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verificarCsrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function formatearPrecio(float $precio): string
{
    return number_format($precio, 2);
}

function formatearFecha(string $fecha): string
{
    $meses = [
        'January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo',
        'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
        'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre',
        'October' => 'Octubre', 'November' => 'Noviembre', 'December' => 'Diciembre'
    ];
    $time = strtotime($fecha);
    return date('d', $time) . ' de ' . ($meses[date('F', $time)] ?? date('F', $time)) . ' de ' . date('Y H:i', $time);
}

function estaAutenticado(): bool
{
    return !empty($_SESSION['usuario_id']) && is_int($_SESSION['usuario_id']);
}

function requerirAutenticacion(): void
{
    if (!estaAutenticado()) {
        $_SESSION['error_login'] = 'Debes iniciar sesion para acceder.';
        redirigir('index.php?controlador=auth&accion=login');
    }
}
