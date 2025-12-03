<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* COLORES INSPIRADOS EN LA TARJETA */
        :root {
            --color-bg-dark: #1A1A1A;
            --color-primary-accent: #6d4c85; /* Morado Oscuro de Fondo */
            --color-card-bg: #222222;
            --color-text-light: #F0F0F0;
        }

        body {
            background-color: var(--color-bg-dark);
            color: var(--color-text-light);
            font-family: 'Poppins', sans-serif; /* Puedes importar Poppins si lo deseas */
        }

        /* Navbar y Encabezados */
        .navbar {
            background-color: var(--color-card-bg) !important;
            border-bottom: 1px solid #333;
        }
        .card-header {
            background-color: var(--color-primary-accent) !important;
            border-color: var(--color-primary-accent) !important;
            color: white !important;
            font-weight: bold;
        }

        /* Estilo de Tarjetas */
        .card {
            background-color: var(--color-card-bg);
            color: var(--color-text-light);
            border: 1px solid #333;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
        }
        
        /* Botones (Ajustamos los colores base) */
        .btn-success { background-color: #4CAF50; border-color: #4CAF50; }
        .btn-success:hover { background-color: #388E3C; border-color: #388E3C; }
        
        .btn-primary { 
            background-color: var(--color-primary-accent); 
            border-color: var(--color-primary-accent);
        }
        .btn-primary:hover { 
            background-color: #5b3e71; 
            border-color: #5b3e71;
        }
        
        /* Contenedor del Gráfico (para el fondo oscuro) */
        #miGrafico {
            background-color: var(--color-card-bg);
        }
        
        /* Contenedor de Bienvenida (con fondo del acento) */
        .bienvenida-card {
            background: var(--color-card-bg);
            /* Aquí es donde se podría integrar la imagen o gradiente de las líneas onduladas */
            position: relative;
            overflow: hidden;
        }

        /* Ajuste de Texto */
        .text-secondary {
            color: #888 !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--color-card-bg) !important;">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">Sistema de Ventas</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                
                <ul class="navbar-nav me-auto"> </ul>
                
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white fw-bold" href="<?= base_url('/usuarios/password') ?>">
                            Hola, Administrador (Cambiar Clave)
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
                <div class="card bienvenida-card shadow-sm border-0">
                    <div class="card-body">
                        <h2>Bienvenido al Panel de Control</h2>
                        <p class="text-secondary">Desde aqu&iacute; puedes administrar tus ventas y productos y revisar las estad&iacute;sticas.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header">
                        <i class="fas fa-chart-bar"></i> Estad&iacute;sticas de Ventas
                    </div>
                    <div class="card-body">
                        <canvas id="miGrafico"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="d-grid gap-3">
                    <a href="<?= base_url('/ventas/nueva') ?>" class="btn btn-success btn-lg shadow-sm">
                        <i class="fas fa-cart-plus"></i> Nueva Venta
                    </a>

                    <a href="<?= base_url('/ventas') ?>" class="btn btn-primary btn-lg shadow-sm">
                        <i class="fas fa-file-invoice-dollar"></i> Historial de Ventas
                    </a>
                    
                    <a href="<?= base_url('/productos') ?>" class="btn btn-info btn-lg text-white shadow-sm">
                        <i class="fas fa-boxes"></i> Ver Productos
                    </a>
                    
                    <a href="<?= base_url('/clientes') ?>" class="btn btn-warning btn-lg text-white shadow-sm">
                        <i class="fas fa-users"></i> Ver Clientes
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Asegúrate de que Chart.js tenga un fondo transparente para que el fondo oscuro se vea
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
                responsive: true,
                scales: { 
                    y: { 
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.1)' },
                        ticks: { color: 'white' }
                    },
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.1)' },
                        ticks: { color: 'white' }
                    }
                },
                plugins: {
                    legend: { labels: { color: 'white' } }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>