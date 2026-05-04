<?php
/**
 * Archivo controlador para validar el inicio de sesión.
 *
 * Este script recibe los datos (username y password) enviados desde el formulario
 * de login y verifica si coinciden con un registro en la tabla `usuarios`
 * de la base de datos `hospital_pro`. Además, recupera el rol del usuario para
 * poder darle acceso a funcionalidades específicas en el sistema.
 */

// Iniciar sesión para poder guardar variables de sesión ($_SESSION)
session_start();

// Incluir el archivo de conexión a la base de datos
require_once("../controladores/conexion.php");

// Verificar si se enviaron los datos por método POST para evitar que el script falle
if (isset($_POST['username']) && isset($_POST['password'])) {
    
    // Asignar los valores recibidos a variables de PHP
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prevenir inyección SQL: Uso de sentencias preparadas
    // 1. Se define la consulta SQL con un placeholder (?)
    $stmt = $conn->prepare("SELECT id_user, username, fk_rol FROM usuarios WHERE username = ? AND password = ?");
    
    if ($stmt) {
        // 2. Se asocian los parámetros a la prepared statement (s = string)
        $stmt->bind_param("ss", $username, $password);
        
        // 3. Se ejecuta la consulta
        $stmt->execute();
        
        // 4. Se obtienen los resultados de la consulta
        $resultado = $stmt->get_result();
        
        // Verificar si se encontró exactamente un registro con ese usuario y contraseña
        if ($resultado->num_rows == 1) {
            
            // Obtener todos los datos devueltos por la consulta en un array asociativo
            $fila = $resultado->fetch_assoc();
            
            // Guardar datos importantes en las variables de sesión
            $_SESSION['usuario_id'] = $fila['id_user']; // ID del usuario
            $_SESSION['usuario'] = $fila['username'];   // Nombre de usuario
            $_SESSION['rol'] = $fila['fk_rol'];         // Rol del usuario (Ej: 1 = Administrador, 2 = Operativo)
            
            // Redirigir al usuario autenticado hacia su panel principal (dashboard)
            header("Location: ../vistas/dashboard.php");
            // Terminar la ejecución para asegurar que no se ejecute más código después de redirigir
            exit; 
            
        } else {
            // Caso de error: Usuario o contraseña no coinciden en la base de datos
            // Opcionalmente podemos enviar una variable en la URL mediante GET para mostrar el error visualmente
            header("Location: ../vistas/login.php?error=credenciales");
            exit;
        }
        
        // Cerrar la sentencia preparada por buenas prácticas
        $stmt->close();
    } else {
        // En caso de que la consulta preparada falle
        echo "Error preparando la consulta a la base de datos.";
    }

} else {
    // Si se accede a este archivo sin enviar el formulario (sin POST), redirigimos al login
    header("Location: ../vistas/login.php");
    exit;
}

// Cerrar la conexión a la base de datos que se abrió en conexion.php
$conn->close();

?>