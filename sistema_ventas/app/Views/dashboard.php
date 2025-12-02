<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistema de Ventas</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=2">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Sistema de Ventas</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                       <a class="nav-link text-white fw-bold" href="<?= base_url('/usuarios/password') ?>">
                         Hola, <?= $usuario; ?> (Cambiar Clave)
                       </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-danger btn-sm text-white ms-2" href="<?= base_url('/logout') ?>">Cerrar Sesi&oacute;n</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2>Bienvenido al Panel de Control</h2>
                        <p class="text-muted">Desde aqu&iacute; puedes administrar tus ventas y productos.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        Estad&iacute;sticas de Ventas
                    </div>
                    <div class="card-body">
                        <canvas id="miGrafico"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="d-grid gap-3">
                    <a href="<?= base_url('/ventas/nueva') ?>" class="btn btn-success btn-lg">Nueva Venta</a>

                    <a href="<?= base_url('/ventas') ?>" class="btn btn-primary btn-lg">Historial de Ventas</a>
                    
                    <a href="<?= base_url('/productos') ?>" class="btn btn-info btn-lg text-white">Ver Productos</a>
                    
                    <a href="<?= base_url('/clientes') ?>" class="btn btn-warning btn-lg text-white">Ver Clientes</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('miGrafico');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio'],
                datasets: [{
                    label: '# de Ventas',
                    data: [12, 19, 3, 5, 2, 3],
                    borderWidth: 1,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)'
                }]
            },
            options: {
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>