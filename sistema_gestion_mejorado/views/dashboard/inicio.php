<?php 
$titulo = 'Panel de Control'; 
$controladorActivo = 'dashboard'; 
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container py-4">
    <div class="mb-4">
        <h3 class="fw-bold text-dark">Bienvenido, <?= e($_SESSION['usuario_nombre']) ?> </h3>
        <p class="text-muted">Este es el resumen actual de tu inventario en Gestiona Peru.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 text-white-50">Total Productos</h6>
                        <h2 class="fw-bold mb-0"><?= $resumen['total'] ?? 0 ?></h2>
                    </div>
                    <i class="bi bi-box-seam fs-1 opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 text-muted">Activos</h6>
                        <h2 class="fw-bold mb-0 text-success"><?= $resumen['activos'] ?? 0 ?></h2>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-success opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 text-muted">Stock Total</h6>
                        <h2 class="fw-bold mb-0 text-dark"><?= $resumen['stock_total'] ?? 0 ?></h2>
                    </div>
                    <i class="bi bi-stack fs-1 text-warning opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-dark text-white p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 text-white-50">Valor Total</h6>
                        <h2 class="fw-bold mb-0">S/ <?= formatearPrecio((float)($resumen['valor_inventario'] ?? 0)) ?></h2>
                    </div>
                    <i class="bi bi-currency-dollar fs-1 text-primary opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 text-center">
        <a href="index.php?controlador=producto&accion=listar" class="btn btn-primary px-4 py-2 shadow-sm">
            <i class="bi bi-list-task me-2"></i>Ir a Gestionar Productos
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>