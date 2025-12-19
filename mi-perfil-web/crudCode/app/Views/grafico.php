<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Gráfico</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Reporte Gráfico de Personas</h1>
        <hr>
        <canvas id="myChart" style="width:100%; max-width:800px; margin:auto;"></canvas>
        <br>
        <div class="text-center">
            <a href="<?php echo base_url(); ?>" class="btn btn-secondary">Volver al listado</a>
        </div>
    </div>

    <script>
        // Recibimos los datos desde PHP (Punto 9.3 del PDF adaptado)
        var xValues = <?php echo $nombres; ?>;
        var yValues = <?php echo $valores; ?>;
        
        // Generamos colores aleatorios para las barras
        var barColors = [];
        for(var i=0; i < xValues.length; i++){
            barColors.push("rgba(" + Math.floor(Math.random() * 255) + "," + Math.floor(Math.random() * 255) + "," + Math.floor(Math.random() * 255) + ", 0.6)");
        }

        new Chart("myChart", {
            type: "bar",
            data: {
                labels: xValues,
                datasets: [{
                    backgroundColor: barColors,
                    data: yValues,
                    label: 'Datos Aleatorios (Ejemplo)'
                }]
            },
            options: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Estadísticas Generales"
                },
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true } }]
                }
            }
        });
    </script>
</body>
</html>