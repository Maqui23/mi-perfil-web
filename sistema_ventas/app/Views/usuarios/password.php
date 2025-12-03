<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">Sistema Ventas</a>
            <div class="collapse navbar-collapse justify-content-end">
                <span class="navbar-text text-white me-3">Hola, <?= $usuario ?></span>
                <a href="<?= base_url('/logout') ?>" class="btn btn-danger btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-white">
                        <h4 class="mb-0">Cambiar Contrase&ntilde;a</h4>
                    </div>
                    <div class="card-body">
                        
                        <?php if(session()->getFlashdata('error')):?>
                            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                        <?php endif;?>

                        <form action="<?= base_url('/usuarios/actualizar_password') ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">Contrase&ntilde;a Actual</label>
                                <input type="password" name="pass_actual" class="form-control" required>
                            </div>
                            <hr>
                            <div class="mb-3">
                                <label class="form-label">Nueva Contrase&ntilde;a</label>
                                <input type="password" name="pass_nuevo" class="form-control" required>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Actualizar</button>
                                <a href="<?= base_url('/dashboard') ?>" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>