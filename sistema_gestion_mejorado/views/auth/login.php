<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Gestión de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Forzamos que el HTML y el BODY ocupen toda la pantalla sin scroll */
        html, body {
            height: 100%;
            margin: 0;
        }
        .fondo-login {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            /* Centrado absoluto con Flexbox */
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 1rem;
        }
        .input-group-text {
            border: none;
        }
        .form-control {
            border: none;
        }
        .form-control:focus {
            box-shadow: none;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body class="fondo-login">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">
            
            <div class="card shadow-lg border-0 overflow-hidden">
                <div class="card-header bg-dark text-white text-center border-0 py-4">
                    <div class="bg-primary rounded-3 d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width:60px;height:60px;">
                        <i class="bi bi-shield-lock-fill fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-0">Bienvenido</h4>
                    <small class="text-white-50">Ingresa tus credenciales</small>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2 py-2 small mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                            <div><?= e($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?controlador=auth&accion=login" novalidate>
                        <div class="mb-3">
                            <label for="correo" class="form-label fw-semibold small text-uppercase text-muted">Correo Electrónico</label>
                            <div class="input-group border rounded shadow-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" class="form-control" id="correo" name="correo" 
                                       placeholder="admin@sistema.pe" required 
                                       value="<?= isset($_POST['correo']) ? e($_POST['correo']) : '' ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="contrasena" class="form-label fw-semibold small text-uppercase text-muted">Contraseña</label>
                            <div class="input-group border rounded shadow-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-key text-muted"></i></span>
                                <input type="password" class="form-control" id="contrasena" name="contrasena" 
                                       placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg fw-semibold shadow-sm mt-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar al Sistema
                        </button>
                    </form>
                </div>

                <div class="card-footer bg-white border-0 text-center pb-4">
                    <small class="text-muted">Sistema de Gestión de Productos - Perú</small>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>