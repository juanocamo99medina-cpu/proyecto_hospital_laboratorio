<?php
/**
 * Archivo de conexión a la base de datos `hospital_pro`.
 *
 * Este archivo establece la conexión con el servidor MySQL local
 * y selecciona la base de datos correspondiente. Si ocurre un error,
 * detiene la ejecución y muestra un mensaje.
 */

// Parámetros de conexión a la base de datos
$host = "localhost";       // Servidor de la base de datos (generalmente localhost en XAMPP)
$usuario = "root";         // Nombre de usuario por defecto en XAMPP
$password = "";            // Contraseña vacía por defecto en XAMPP
$base_datos = "hospital_pro"; // Nombre de la base de datos del hospital

// Crear la conexión usando la extensión MySQLi de PHP
$conn = new mysqli($host, $usuario, $password, $base_datos);

// Verificar si hubo un error en la conexión
if ($conn->connect_error) {
    // Si la conexión falla, se muestra un mensaje de error y se termina el script
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}

// Establecer el conjunto de caracteres a utf8mb4 para soportar caracteres especiales y emojis correctamente
$conn->set_charset("utf8mb4");

?>
