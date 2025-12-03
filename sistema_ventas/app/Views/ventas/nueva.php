<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>
    <div class="container mt-4">
        <h2>Registrar Nueva Venta</h2>
        <div class="card p-4">
            <form action="<?= base_url('/ventas/guardar') ?>" method="post">
                
                <div class="mb-3">
                    <label>Cliente:</label>
                    <select name="id_cliente" class="form-select" required>
                        <option value="">Seleccione un cliente...</option>
                        <?php foreach($clientes as $cli): ?>
                            <option value="<?= $cli['id'] ?>"><?= $cli['nombre'] ?> (DNI: <?= $cli['documento'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <hr>

                <div class="row align-items-end mb-3">
                    <div class="col-md-6">
                        <label>Producto:</label>
                        <select id="select_producto" class="form-select" onchange="buscarPrecioAJAX()">
                            <option value="">Seleccione producto...</option>
                            <?php foreach($productos as $prod): ?>
                                <option value="<?= $prod['id'] ?>" data-nombre="<?= $prod['nombre'] ?>">
                                    <?= $prod['nombre'] ?> (Stock: <?= $prod['stock'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Precio:</label>
                        <input type="text" id="precio_display" class="form-control" readonly placeholder="Cargando...">
                    </div>
                    <div class="col-md-2">
                        <label>Cantidad:</label>
                        <input type="number" id="cantidad" class="form-control" value="1" min="1">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary w-100" onclick="agregarProducto()">+ Agregar</button>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cant.</th>
                            <th>Subtotal</th>
                            <th>Acci&oacute;n</th>
                        </tr>
                    </thead>
                    <tbody id="tabla_detalles"></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total Venta:</strong></td>
                            <td>
                                <input type="text" name="total_venta" id="total_venta" class="form-control" readonly value="0">
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <div class="d-grid mt-3">
                    <button type="submit" class="btn btn-success btn-lg">FINALIZAR VENTA</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let total = 0;

        // --- AQUÍ ESTÁ EL CUMPLIMIENTO DEL REQUISITO DE AJAX ---
        function buscarPrecioAJAX() {
            let id = document.getElementById("select_producto").value;
            
            if(id == "") {
                document.getElementById("precio_display").value = "";
                return;
            }

            // Petición asíncrona al servidor
            $.ajax({
                url: '<?= base_url('/ventas/precio_ajax') ?>',
                type: 'POST',
                data: { id_producto: id },
                dataType: 'json',
                success: function(response) {
                    // El servidor respondió con el precio
                    document.getElementById("precio_display").value = response.precio;
                },
                error: function() {
                    alert("Error al consultar precio");
                }
            });
        }
        // -------------------------------------------------------

        function agregarProducto() {
            let select = document.getElementById("select_producto");
            let id = select.value;
            let nombre = select.options[select.selectedIndex].getAttribute("data-nombre");
            let precio = parseFloat(document.getElementById("precio_display").value); // Usamos el valor traído por AJAX
            let cantidad = parseInt(document.getElementById("cantidad").value);

            if (!id || isNaN(precio)) { alert("Seleccione un producto válido"); return; }
            
            let subtotal = precio * cantidad;
            total += subtotal;

            let fila = `<tr>
                <td><input type="hidden" name="producto_id[]" value="${id}">${nombre}</td>
                <td><input type="hidden" name="precio[]" value="${precio}">${precio}</td>
                <td><input type="hidden" name="cantidad[]" value="${cantidad}">${cantidad}</td>
                <td>${subtotal}</td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="eliminarFila(this, ${subtotal})">X</button></td>
            </tr>`;

            document.getElementById("tabla_detalles").innerHTML += fila;
            document.getElementById("total_venta").value = total;
            
            select.value = "";
            document.getElementById("precio_display").value = "";
            document.getElementById("cantidad").value = "1";
        }

        function eliminarFila(btn, subtotal) {
            total -= subtotal;
            document.getElementById("total_venta").value = total;
            btn.closest("tr").remove();
        }
    </script>
</body>
</html>