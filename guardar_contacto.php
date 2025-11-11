<?php
// Datos de conexión a MySQL
$host = "localhost"; 
$usuario = "root";  // Por defecto en XAMPP/WAMP
$clave = "";         // Vacía por defecto
$base_datos = "contactos_uniajc";

// Conectar con la base de datos
$conn = new mysqli($host, $usuario, $clave, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Recibir datos del formulario
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$mensaje = $_POST['mensaje'];

// Preparar consulta para evitar inyección SQL
$stmt = $conn->prepare("INSERT INTO mensajes (nombre, correo, telefono, mensaje) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nombre, $correo, $telefono, $mensaje);

// Ejecutar y verificar
if ($stmt->execute()) {
    echo "ok";
} else {
    echo "error";
}

$stmt->close();
$conn->close();
?>
