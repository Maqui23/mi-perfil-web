<?php
// 1. Declaras la variable como $conexion
$conexion = new mysqli("localhost", "admin", "admin123", "ajaxbd");

// 2. CORREGIDO: Usas $conexion para revisar si conectó
if ($conexion->connect_errno) die($conexion->connect_error);

if (empty($_POST['nombres']) || empty($_POST['apellidos'])) {
    die("Faltan datos");
}

$nombres = $_POST['nombres'];
$apellidos = $_POST['apellidos'];

$sql = "INSERT INTO personas (nombres, apellidos) VALUES ('$nombres', '$apellidos')";

// 3. CORREGIDO: Usas $conexion para ejecutar el INSERT
if (!$conexion->query($sql)) {
    die("Error al guardar: " . $conexion->error);
}

die("Guardado con éxito");
?>