<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Producto
{
    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = Database::conectar();
    }

    public function listar(string $busqueda = '', string $estado = ''): array
    {
        $sql = 'SELECT * FROM productos WHERE 1=1';
        $params = [];

        if (!empty($busqueda)) {
            $sql .= ' AND (nombre LIKE :busquedaNombre OR descripcion LIKE :busquedaDesc)';
            $params['busquedaNombre'] = '%' . $busqueda . '%';
            $params['busquedaDesc'] = '%' . $busqueda . '%';
        }

        if (!empty($estado) && in_array($estado, ['activo', 'inactivo'], true)) {
            $sql .= ' AND estado = :estado';
            $params['estado'] = $estado;
        }

        $sql .= ' ORDER BY creado_en DESC';

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtener(int $id): ?array
    {
        $stmt = $this->conexion->prepare('SELECT * FROM productos WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public function crear(array $datos): bool
    {
        $stmt = $this->conexion->prepare(
            'INSERT INTO productos (nombre, descripcion, precio, stock, estado) 
             VALUES (:nombre, :descripcion, :precio, :stock, :estado)'
        );
        return $stmt->execute([
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'],
            'precio' => $datos['precio'],
            'stock' => $datos['stock'],
            'estado' => $datos['estado'],
        ]);
    }

    public function actualizar(int $id, array $datos): bool
    {
        $stmt = $this->conexion->prepare(
            'UPDATE productos 
             SET nombre = :nombre, descripcion = :descripcion, precio = :precio, 
                 stock = :stock, estado = :estado 
             WHERE id = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'],
            'precio' => $datos['precio'],
            'stock' => $datos['stock'],
            'estado' => $datos['estado'],
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->conexion->prepare('DELETE FROM productos WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function resumen(): array
    {
        $sql = 'SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN estado = "activo" THEN 1 ELSE 0 END) as activos,
            SUM(CASE WHEN estado = "inactivo" THEN 1 ELSE 0 END) as inactivos,
            SUM(stock) as stock_total,
            SUM(precio * stock) as valor_inventario
            FROM productos';
        $stmt = $this->conexion->query($sql);
        return $stmt->fetch();
    }
}
