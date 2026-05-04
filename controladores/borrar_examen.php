<?php
/**
 * =========================================================================
 * CONTROLADOR: BORRAR EXAMEN (MYSQL PERSISTENTE)
 * =========================================================================
 * Elimina un registro de la tabla `laboratorio` basándose en su ID.
 * =========================================================================
 */
session_start();
require_once("conexion.php");

// 1. Validar Seguridad: Verificar sesión administrativa activa
if (!isset($_SESSION['usuario'])) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Sesión expirada"]);
    exit;
}

// 2. Obtener Parámetros: ID del registro a eliminar
$id = $_POST['id'] ?? null;

if (!$id) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "ID de registro no proporcionado"]);
    exit;
}

// 3. Ejecutar Eliminación: Uso de Prepared Statements para seguridad
$stmt = $conn->prepare("DELETE FROM laboratorio WHERE id_lab = ?");
$stmt->bind_param("i", $id);

header('Content-Type: application/json');
if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Registro eliminado correctamente"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error al eliminar de la base de datos"]);
}

// 4. Cierre de Recursos
$stmt->close();
$conn->close();
?>
