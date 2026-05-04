<?php
/**
 * Layout Head - Configuración crítica de estilos
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabSys — Sistema de Laboratorio Clínico</title>
    
    <!-- Fuentes Premium -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Librerías Externas -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    
    <!-- Enlace al CSS Premium - Ruta Robusta -->
    <link rel="stylesheet" href="../css/estilos.css?v=<?php echo time(); ?>">
    
    <!-- Estilo de seguridad en caso de fallo de carga externa -->
    <style>
        body { background-color: #0a0f1a; color: #e8f0fe; } /* Fallback background */
    </style>
</head>
<body class="admin-body">
<div class="scan-line"></div>
