<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Venta - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h4>Detalle de Venta #<?= $venta['id'] ?></h4>
                <a href="<?= base_url('/ventas') ?>" class="btn btn-secondary btn-sm">Volver al Historial</a>
            </div>
            <div class="card-body">
                
                <div class="row mb-4">
                    <div class="col-md-4">
                        <strong>Cliente:</strong> <?= $venta['cliente'] ?> <br>
                        <strong>Documento:</strong> <?= $venta['documento'] ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Fecha:</strong> <?= $venta['fecha'] ?> <br>
                        <strong>Vendedor:</strong> <?= $venta['vendedor'] ?>
                    </div>
                    <div class="col-md-4 text-end">
                        <h3 class="text-primary">Total: $ <?= number_format($venta['total'], 2) ?></h3>
                    </div>
                </div>

                <table class="table table-bordered table-striped">
                    <thead class="table-secondary">
                        <tr>
                            <th>C&oacute;digo</th>
                            <th>Producto</th>
                            <th>Precio Unit.</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($detalles as $d): ?>
                        <tr>
                            <td><?= $d['codigo'] ?></td>
                            <td><?= $d['nombre'] ?></td>
                            <td>$ <?= number_format($d['precio'], 2) ?></td>
                            <td><?= $d['cantidad'] ?></td>
                            <td>$ <?= number_format($d['subtotal'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="text-center mt-4">
                    <button onclick="window.print()" class="btn btn-primary btn-lg">Imprimir Comprobante</button>
                </div>

            </div>
        </div>
    </div>
</body>
</html>