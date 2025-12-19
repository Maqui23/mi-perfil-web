<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <title>CRUD Codeigniter</title>
    <style>
        @media print {
            .no-print { display: none; } 
            .table { width: 100%; border: 1px solid #000; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>CRUD con Codeigniter 4 --UNAP--</h1>
        
        <div class="row no-print">
            <div class="col-sm-12">
                <form method="POST" action="<?php echo base_url().'/crear' ?>">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" required>
                    
                    <label for="paterno">Apellido paterno</label>
                    <input type="text" name="paterno" id="paterno" class="form-control" required>
                    
                    <label for="materno">Apellido materno</label>
                    <input type="text" name="materno" id="materno" class="form-control" required>

                    <label for="correo">Correo Electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control" required>
                    <br>
                    <button class="btn btn-primary">Guardar</button>
                </form>
            </div>
        </div>
        <hr class="no-print">
        
        <h2>Listado de personas</h2>

        <div class="row no-print">
            <div class="col-sm-12 text-right">
                <a href="<?php echo base_url().'/reporte/pdf' ?>" class="btn btn-danger btn-sm" target="_blank">PDF</a>
                <a href="<?php echo base_url().'/reporte/excel' ?>" class="btn btn-success btn-sm">Excel</a>
                <a href="<?php echo base_url().'/reporte/csv' ?>" class="btn btn-info btn-sm">CSV</a>
                <a href="<?php echo base_url().'/reporte/grafico' ?>" class="btn btn-primary btn-sm" target="_blank">Ver Gráficos</a>
                <button onclick="window.print()" class="btn btn-secondary btn-sm">Imprimir Lista</button>
            </div>
        </div>
        <br>

        <div class="row">
            <div class="col-sm-12">
                <div class="table table-responsive">
                    <table class="table table-hover table-bordered">
                        <tr>
                            <th>Nombre</th>
                            <th>Apellido paterno</th>
                            <th>Apellido materno</th>
                            <th>Correo</th> <th class="no-print">Editar</th>
                            <th class="no-print">Eliminar</th>
                        </tr>
                        <?php foreach($datos as $key): ?>
                        <tr>
                            <td><?php echo $key->nombre ?></td>
                            <td><?php echo $key->paterno ?></td>
                            <td><?php echo $key->materno ?></td>
                            <td><?php echo $key->correo ?></td> <td class="no-print">
                                <a href="<?php echo base_url().'/obtenerNombre/'.$key->id_nombre ?>" class="btn btn-warning btn-sm">Editar</a>
                            </td>
                            <td class="no-print">
                                <a href="<?php echo base_url().'/eliminar/'.$key->id_nombre ?>" class="btn btn-danger btn-sm">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script type="text/javascript">
        let mensaje = '<?php echo $mensaje ?>';
        if (mensaje == '1') { swal(':D', 'Agregado con exito!', 'success'); }
        else if (mensaje == '0') { swal(':(', 'Fallo al agregar!', 'error'); }
        else if (mensaje == '2') { swal(':D', 'Actualizado con exito!', 'success'); }
        else if (mensaje == '3') { swal(':(', 'Fallo al Actualizar!', 'error'); }
        else if (mensaje == '4') { swal(':D', 'Eliminado con exito!', 'success'); }
        else if (mensaje == '5') { swal(':(', 'Fallo al eliminar!', 'error'); }
    </script>
</body>
</html>