<?php $titulo = 'Registrar Producto'; $controladorActivo = 'producto'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <a href="index.php?controlador=producto&accion=listar" class="btn btn-outline-secondary btn-sm mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Volver
                    </a>
                    <h4 class="fw-bold text-dark mb-0">
                        <i class="bi bi-plus-circle text-primary me-2"></i>Registrar Producto
                    </h4>
                    <p class="text-muted small mb-0">Completa los datos del nuevo producto</p>
                </div>

                <div class="card-body px-4 pb-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                            <div><?= e($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?controlador=producto&accion=crear" novalidate>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="nombre" class="form-label fw-semibold small text-uppercase text-muted">
                                    Nombre <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-tag text-muted"></i></span>
                                    <input type="text" class="form-control" id="nombre" name="nombre" maxlength="200" required value="<?= e($datos['nombre'] ?? '') ?>">
                                </div>
                            </div> <div class="col-12">
                                <label for="descripcion" class="form-label fw-semibold small text-uppercase text-muted">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= e($datos['descripcion'] ?? '') ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="precio" class="form-label fw-semibold small text-uppercase text-muted">
                                    Precio (S/) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-currency-dollar text-muted"></i></span>
                                    <input type="number" class="form-control" id="precio" name="precio" min="0" step="0.01" required value="<?= e((string)($datos['precio'] ?? '')) ?>">
                                </div>
                            </div> <div class="col-md-6">
                                <label for="stock" class="form-label fw-semibold small text-uppercase text-muted">
                                    Stock <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-boxes text-muted"></i></span>
                                    <input type="number" class="form-control" id="stock" name="stock" min="0" step="1" required value="<?= e((string)($datos['stock'] ?? '')) ?>">
                                </div>
                            </div> <div class="col-12">
                                <label class="form-label fw-semibold small text-uppercase text-muted">
                                    Estado <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="estado" id="estadoActivo" value="activo" <?= ($datos['estado'] ?? 'activo') === 'activo' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="estadoActivo">
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Activo</span>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="estado" id="estadoInactivo" value="inactivo" <?= ($datos['estado'] ?? '') === 'inactivo' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="estadoInactivo">
                                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Inactivo</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 pt-2">
                                <hr>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-2"></i>Guardar Producto
                                </button>
                                <a href="index.php?controlador=producto&accion=listar" class="btn btn-outline-secondary ms-2">Cancelar</a>
                            </div>
                        </div> </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>