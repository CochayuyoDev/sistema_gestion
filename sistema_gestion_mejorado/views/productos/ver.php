<?php $titulo = 'Detalle del Producto'; $controladorActivo = 'producto'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <a href="index.php?controlador=producto&accion=listar" class="btn btn-outline-secondary btn-sm mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Volver al listado
                    </a>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:56px;height:56px;">
                            <i class="bi bi-box-seam fs-3"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-dark mb-0"><?= e($producto['nombre']) ?></h4>
                            <span class="badge <?= $producto['estado'] === 'activo' ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25' ?>">
                                <i class="bi bi-<?= $producto['estado'] === 'activo' ? 'check-circle' : 'x-circle' ?> me-1"></i><?= ucfirst($producto['estado']) ?>
                            </span>
                        </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="text-muted small text-uppercase fw-bold letter-spacing">Descripcion</label>
                            <p class="mb-0 text-secondary"><?= nl2br(e($producto['descripcion'])) ?: '<em class="text-muted">Sin descripcion</em>' ?></p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small text-uppercase fw-bold letter-spacing">Precio</label>
                            <p class="mb-0 fw-bold text-primary fs-3">S/ <?= formatearPrecio((float)$producto['precio']) ?></p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small text-uppercase fw-bold letter-spacing">Stock Disponible</label>
                            <p class="mb-0 fw-bold fs-3 text-dark"><?= (int)$producto['stock'] ?> <small class="text-muted fs-6 fw-normal">unidades</small></p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small text-uppercase fw-bold letter-spacing">ID del Producto</label>
                            <p class="mb-0 fw-bold text-dark fs-3">#<?= (int)$producto['id'] ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small text-uppercase fw-bold letter-spacing">Fecha de Creacion</label>
                            <p class="mb-0"><i class="bi bi-calendar-plus text-primary me-2"></i><?= formatearFecha($producto['creado_en']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small text-uppercase fw-bold letter-spacing">Ultima Actualizacion</label>
                            <p class="mb-0"><i class="bi bi-calendar-check text-primary me-2"></i><?= formatearFecha($producto['actualizado_en']) ?></p>
                        </div>
                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <a href="index.php?controlador=producto&accion=editar&id=<?= (int)$producto['id'] ?>" class="btn btn-primary">
                            <i class="bi bi-pencil me-2"></i>Editar Producto
                        </a>
                        <a href="index.php?controlador=producto&accion=eliminar&id=<?= (int)$producto['id'] ?>" class="btn btn-outline-danger btn-eliminar">
                            <i class="bi bi-trash me-2"></i>Eliminar
                        </a>
                    </div>
            </div>
    </div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
