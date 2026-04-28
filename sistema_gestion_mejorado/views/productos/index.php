<?php $titulo = 'Productos'; $controladorActivo = 'producto'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-0 text-dark"><i class="bi bi-box-seam text-primary me-2"></i>Gestion de Productos</h3>
            <p class="text-muted mb-0 small">Administra el catalogo de productos</p>
        </div>
        <a href="index.php?controlador=producto&accion=crear" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg me-1"></i>Registrar Producto
        </a>
    </div>

    <?php if (!empty($_SESSION['exito'])): ?>
        <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill flex-shrink-0"></i>
            <div><?= e($_SESSION['exito']) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['exito']); ?>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom-0 pt-4 px-4">
            <form method="GET" action="index.php" class="row g-2 align-items-end">
                <input type="hidden" name="controlador" value="producto">
                <input type="hidden" name="accion" value="listar">
                <div class="col-12 col-md-5">
                    <label class="form-label small text-muted text-uppercase fw-semibold mb-1">Buscar</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control bg-light border-start-0 ps-0" name="busqueda" placeholder="Nombre o descripcion..." value="<?= isset($busqueda) ? e($busqueda) : '' ?>">
                    </div>
                <div class="col-8 col-md-4">
                    <label class="form-label small text-muted text-uppercase fw-semibold mb-1">Estado</label>
                    <select name="estado" class="form-select bg-light">
                        <option value="">Todos</option>
                        <option value="activo" <?= (isset($estado) && $estado === 'activo') ? 'selected' : '' ?>>Activo</option>
                        <option value="inactivo" <?= (isset($estado) && $estado === 'inactivo') ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                </div>
                <div class="col-4 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button>
                    <a href="index.php?controlador=producto&accion=listar" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>
        </div>
        <div class="card-body px-0 pt-0">
            <?php if (empty($productos)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox empty-state-icon"></i>
                    <h5 class="text-muted mt-3">No se encontraron productos</h5>
                    <p class="text-muted small mb-0">Intenta con otros terminos de busqueda o registra uno nuevo.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Producto</th>
                                <th class="text-end">Precio</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Estado</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td class="ps-4 text-muted small fw-semibold">#<?= (int)$producto['id'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;">
                                            <i class="bi bi-box"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?= e($producto['nombre']) ?></div>
                                            <small class="text-muted text-truncate d-inline-block" style="max-width:200px;"><?= e(substr($producto['descripcion'] ?? '', 0, 40)) ?><?= strlen($producto['descripcion'] ?? '') > 40 ? '...' : '' ?></small>
                                        </div>
                                </td>
                                <td class="text-end fw-bold text-primary">S/ <?= formatearPrecio((float)$producto['precio']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border"><?= (int)$producto['stock'] ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ($producto['estado'] === 'activo'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><i class="bi bi-check-circle me-1"></i>Activo</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25"><i class="bi bi-x-circle me-1"></i>Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="index.php?controlador=producto&accion=ver&id=<?= (int)$producto['id'] ?>" class="btn btn-sm btn-outline-info btn-icon" title="Ver detalle"><i class="bi bi-eye"></i></a>
                                        <a href="index.php?controlador=producto&accion=editar&id=<?= (int)$producto['id'] ?>" class="btn btn-sm btn-outline-primary btn-icon" title="Editar"><i class="bi bi-pencil"></i></a>
                                        <a href="index.php?controlador=producto&accion=eliminar&id=<?= (int)$producto['id'] ?>" class="btn btn-sm btn-outline-danger btn-icon btn-eliminar" title="Eliminar"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
