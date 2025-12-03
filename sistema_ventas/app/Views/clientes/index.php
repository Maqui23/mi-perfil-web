<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">Sistema Ventas</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/productos') ?>">Productos</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('/clientes') ?>">Clientes</a></li>
                </ul>
                <span class="navbar-text text-white me-3">Hola, <?= $usuario ?></span>
                <a href="<?= base_url('/logout') ?>" class="btn btn-danger btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Gesti&oacute;n de Clientes</h2>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCliente" onclick="limpiarModal()">
                + Nuevo Cliente
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="tablaClientes" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Documento</th>
                            <th>Tel&eacute;fono</th>
                            <th>Direcci&oacute;n</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($clientes as $cli): ?>
                        <tr>
                            <td><?= $cli['nombre'] ?></td>
                            <td><?= $cli['documento'] ?></td>
                            <td><?= $cli['telefono'] ?></td>
                            <td><?= $cli['direccion'] ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm" 
                                    onclick="editar(<?= $cli['id'] ?>, '<?= $cli['nombre'] ?>', '<?= $cli['documento'] ?>', '<?= $cli['telefono'] ?>', '<?= $cli['direccion'] ?>')">
                                    Editar
                                </button>
                                <a href="<?= base_url('/clientes/eliminar/'.$cli['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro de eliminar?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCliente" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('/clientes/guardar') ?>" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title">Datos del Cliente</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id">
                        <div class="mb-2">
                            <label>Nombre Completo</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Documento (DNI/RUC)</label>
                            <input type="text" name="documento" id="documento" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Tel&eacute;fono</label>
                            <input type="text" name="telefono" id="telefono" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label>Direcci&oacute;n</label>
                            <input type="text" name="direccion" id="direccion" class="form-control">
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
        $(document).ready(function () {
            $('#tablaClientes').DataTable();
        });

        function editar(id, nombre, documento, telefono, direccion) {
            $('#id').val(id);
            $('#nombre').val(nombre);
            $('#documento').val(documento);
            $('#telefono').val(telefono);
            $('#direccion').val(direccion);
            var myModal = new bootstrap.Modal(document.getElementById('modalCliente'));
            myModal.show();
        }

        function limpiarModal(){
            $('#id').val('');
            $('form')[0].reset();
        }
    </script>
</body>
</html>