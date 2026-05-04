<?php
/**
 * =========================================================================
 * CONTROLADOR: GUARDAR EXAMEN
 * =========================================================================
 * Procesador de peticiones AJAX para insertar nuevos registros en MySQL.
 * =========================================================================
 */
session_start();
require_once("conexion.php");

// 1. Validar Seguridad (Autenticación)
if (!isset($_SESSION['usuario'])) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Accese al sistema para realizar esta acción"]);
    exit;
}

// 2. Extracción de Parámetros POST (Sanitización por defecto de MySQLi)
$tipo   = $_POST['tipo'] ?? 'Examen General';
$estado = $_POST['estado'] ?? 'Pendiente';
$fecha  = $_POST['fecha'] ?? date('Y-m-d');

// 3. Preparación de Sentencia SQL Protegida (Prepared Statements)
$stmt = $conn->prepare("INSERT INTO laboratorio (tipo_examen, resultado, fecha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $tipo, $estado, $fecha);

// 4. Ejecución y Respuesta en formato estándar de API JSON
header('Content-Type: application/json');
if ($stmt->execute()) {
    echo json_encode(["status" => "success", "id" => $conn->insert_id]);
} else {
    echo json_encode(["status" => "error", "message" => "Error interno de base de datos"]);
}

// 5. Cierre de Recursos
$stmt->close();
$conn->close();
?>
