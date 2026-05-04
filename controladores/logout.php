<?php
/**
 * Archivo controlador para cerrar la sesión del usuario.
 *
 * Este script se encarga de destruir todas las variables de sesión
 * y redirigir al usuario de vuelta a la página principal de login,
 * garantizando que ninguna otra persona pueda acceder a su cuenta.
 */

// Se debe llamar a session_start() primero para tener acceso a la sesión actual
session_start();

// Destruye completamente la información registrada de la sesión (como $_SESSION['usuario'])
session_destroy();

// Redirigir al usuario a la página de inicio de sesión de manera segura
// La ruta es relativa a este archivo que se encuentra dentro de "./controladores/"
header("Location: ../vistas/login.php");
// Terminar la ejecución para mayor seguridad
exit;
?>