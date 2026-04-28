<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Usuario
{
    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = Database::conectar();
    }

    public function buscarPorCorreo(string $correo): ?array
    {
        $stmt = $this->conexion->prepare('SELECT * FROM usuarios WHERE correo = :correo LIMIT 1');
        $stmt->execute(['correo' => $correo]);
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }
}