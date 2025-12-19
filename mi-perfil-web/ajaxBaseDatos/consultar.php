<?php
// Activar reporte de errores para ver qué pasa si falla
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

// 1. Conexión
// Asegúrate que el usuario 'admin' existe en tu MySQL. Si usas XAMPP/WAMP por defecto suele ser 'root' y sin contraseña.
$conexion = new mysqli("localhost", "admin", "admin123", "ajaxbd");

// 2. Verificar conexión
if ($conexion->connect_errno) {
    // Enviamos un JSON de error para que el JS no falle silenciosamente
    echo json_encode(["error" => "Fallo al conectar: " . $conexion->connect_error]);
    exit();
}

$query = "SELECT * FROM personas ORDER BY id DESC";
$datos = [];

// 3. Consulta
if ($result = $conexion->query($query)) {
    while ($row = $result->fetch_assoc()) {
        $datos[] = [
            "id" => $row["id"],
            "nombres" => $row["nombres"],
            "apellidos" => $row["apellidos"]
        ];
    }
    $result->free();
} else {
    // Si falla la consulta (ej. tabla no existe)
    echo json_encode(["error" => "Error en la consulta SQL: " . $conexion->error]);
    exit();
}

echo json_encode($datos, JSON_UNESCAPED_UNICODE);
?>