<?php
/**
 * =========================================================================
 * RUTA: VISTAS/DASHBOARD.PHP
 * =========================================================================
 * Panel central del sistema de administración hospitalaria (HOSPITAL LABSYS).
 * Diseñado con arquitectura modular basada en componentes de vista
 * (vistas/layout/) y (vistas/admin/) para máxima claridad y limpieza.
 * =========================================================================
 */
session_start();

// CAPA DE SEGURIDAD: Impedir acceso a invitados sin token de sesión válido
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Variables Globales de Sesión para los componentes dinámicos
$nombreUsuario = $_SESSION['usuario'];

/*==========================================================================
  CARGA DE COMPONENTES DEL DASHBOARD
  ==========================================================================*/

// 1. CARGA DEL HEAD (HTML, Metatags, Fuentes Google, Librerías externas)
include 'layout/head.php';

// 2. BARRA DE NAVEGACIÓN (Interactividad SPA y Acceso a Usuario)
include 'layout/nav.php';

/**
 * ÁREA PRINCIPAL (<main>):
 * Contenedor de las vistas dinámicas (Single Page Application).
 * El cambio de "vistas" se gestiona por JavaScript (dashboard.js) ocultando/mostrando clases activas.
 */
?>
<main>
    <?php 
    /**
     * INCLUSIÓN DE MÓDULOS DEL ADMINISTRADOR:
     * El navegador carga todos estos archivos por defecto, pero JS asegura que solo 
     * uno sea visible al usuario al mismo tiempo usando la clase CSS '.page.active'.
     */
    include 'admin/inicio.php';   // Resumen general y estadísticas rápidas
    include 'admin/agregar.php';  // Formulario de registro de nuevas muestras
    include 'admin/listado.php'; // Gestión y visualización de registros reales
    include 'admin/analisis.php'; // Módulo de analítica avanzada (Charts.js)
    include 'admin/reporte.php';  // Generador de informes oficiales HTML/PDF
    ?>
</main>
<?php

// 4. CIERRE DEL DOCUMENTO (Modales de Alerta, Footers y Carga de scripts JS)
include 'layout/footer.php';
?>