<?php 
$titulo = 'Editar Producto'; 
$controladorActivo = 'producto'; 
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <a href="index.php?controlador=producto&accion=listar" class="btn btn-outline-secondary btn-sm mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Volver
                    </a>
                    <h4 class="fw-bold text-dark mb-0">
                        <i class="bi bi-pencil-square text-primary me-2"></i>Editar Producto #<?= (int)$producto['id'] ?>
                    </h4>
                    <p class="text-muted small mb-0">Modifica los campos necesarios para actualizar el producto</p>
                </div>
                
                <div class="card-body px-4 pb-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                            <div><?= e($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?controlador=producto&accion=editar&id=<?= (int)$producto['id'] ?>" novalidate>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="nombre" class="form-label fw-semibold small text-uppercase text-muted">Nombre del Producto <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                       value="<?= e($producto['nombre']) ?>" required maxlength="200">
                            </div>

                            <div class="col-12">
                                <label for="descripcion" class="form-label fw-semibold small text-uppercase text-muted">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= e($producto['descripcion']) ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="precio" class="form-label fw-semibold small text-uppercase text-muted">Precio (S/) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-currency-dollar"></i></span>
                                    <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio" 
                                           value="<?= (float)$producto['precio'] ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="stock" class="form-label fw-semibold small text-uppercase text-muted">Stock Actual <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-boxes"></i></span>
                                    <input type="number" min="0" class="form-control" id="stock" name="stock" 
                                           value="<?= (int)$producto['stock'] ?>" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold d-block small text-uppercase text-muted">Estado</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="estado" id="estadoActivo" value="activo" 
                                               <?= $producto['estado'] === 'activo' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="estadoActivo">
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Activo</span>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="estado" id="estadoInactivo" value="inactivo" 
                                               <?= $producto['estado'] === 'inactivo' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="estadoInactivo">
                                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Inactivo</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 pt-3 border-top mt-4">
                                <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                    <i class="bi bi-save me-2"></i>Actualizar Cambios
                                </button>
                                <a href="index.php?controlador=producto&accion=listar" class="btn btn-outline-secondary ms-2">Cancelar</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>