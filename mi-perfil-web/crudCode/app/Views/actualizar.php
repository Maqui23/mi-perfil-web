<?php 
    $idNombre = $datos[0]['id_nombre'];
    $nombre = $datos[0]['nombre'];
    $paterno = $datos[0]['paterno'];
    $materno = $datos[0]['materno'];
    // RECUPERAMOS EL CORREO
    $correo = $datos[0]['correo']; 
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <title>Actualiza un nombre</title>
</head>
<body>
    <div class="container">
        <h1>CRUD con Codeigniter 4 --UNAP--</h1>
        <div class="row">
            <div class="col-sm-12">
                <form method="POST" action="<?php echo base_url().'/actualizar' ?>">
                    <input type="text" id="idNombre" name="idNombre" hidden="" value="<?php echo $idNombre ?>">
                    
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo $nombre ?>">
                    
                    <label for="paterno">Apellido paterno</label>
                    <input type="text" name="paterno" id="paterno" class="form-control" value="<?php echo $paterno ?>">
                    
                    <label for="materno">Apellido materno</label>
                    <input type="text" name="materno" id="materno" class="form-control" value="<?php echo $materno ?>">

                    <label for="correo">Correo Electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control" value="<?php echo $correo ?>">
                    
                    <br>
                    <button class="btn btn-warning">Guardar</button>
                    <a href="<?php echo base_url(); ?>" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>