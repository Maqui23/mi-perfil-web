<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">Sistema Ventas</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('/productos') ?>">Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Clientes</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Ventas</a></li>
                </ul>
                <span class="navbar-text text-white me-3">Hola, <?= $usuario ?></span>
                <a href="<?= base_url('/logout') ?>" class="btn btn-danger btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Gesti&oacute;n de Productos</h2>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalProducto" onclick="limpiarModal()">
                + Nuevo Producto
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="tablaProductos" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>C&oacute;digo</th>
                            <th>Nombre</th>
                            <th>Stock</th>
                            <th>Precio Venta</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($productos as $prod): ?>
                        <tr>
                            <td><?= $prod['codigo'] ?></td>
                            <td><?= $prod['nombre'] ?></td>
                            <td><?= $prod['stock'] ?></td>
                            <td>$ <?= number_format($prod['precio_venta'], 2) ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm" 
                                    onclick="editar(<?= $prod['id'] ?>, '<?= $prod['codigo'] ?>', '<?= $prod['nombre'] ?>', '<?= $prod['precio_compra'] ?>', '<?= $prod['precio_venta'] ?>', '<?= $prod['stock'] ?>')">
                                    Editar
                                </button>
                                <a href="<?= base_url('/productos/eliminar/'.$prod['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro de eliminar?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalProducto" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('/productos/guardar') ?>" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title">Datos del Producto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id">
                        <div class="mb-2">
                            <label>C&oacute;digo</label>
                            <input type="text" name="codigo" id="codigo" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <label>Precio Compra</label>
                                <input type="number" step="0.01" name="precio_compra" id="precio_compra" class="form-control" required>
                            </div>
                            <div class="col-6 mb-2">
                                <label>Precio Venta</label>
                                <input type="number" step="0.01" name="precio_venta" id="precio_venta" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label>Stock</label>
                            <input type="number" name="stock" id="stock" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Inicializar DataTables
        $(document).ready(function () {
            $('#tablaProductos').DataTable();
        });

        // Función para llenar el modal al editar
        function editar(id, codigo, nombre, compra, venta, stock) {
            $('#id').val(id);
            $('#codigo').val(codigo);
            $('#nombre').val(nombre);
            $('#precio_compra').val(compra);
            $('#precio_venta').val(venta);
            $('#stock').val(stock);
            var myModal = new bootstrap.Modal(document.getElementById('modalProducto'));
            myModal.show();
        }

        function limpiarModal(){
            $('#id').val('');
            $('form')[0].reset();
        }
    </script>
</body>
</html>