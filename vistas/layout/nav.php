<?php
/**
 * Layout Nav - Barra de navegación interactiva simplificada
 */
?>
<nav>
  <div class="nav-brand">Lab<span>Sys</span></div>
  <div class="nav-items">
    <div class="nav-item active" id="nav-inicio" onclick="showPage('inicio',this)">
      🏠 Inicio
    </div>
    <div class="nav-item">
      🗂 Gestión
      <div class="nav-dropdown">
        <a href="#" onclick="showPage('agregar',null); return false;" class="active-sub">➕ Agregar Nuevo</a>
        <a href="#" onclick="showPage('listado',null); return false;">📋 Ver Listado</a>
      </div>
    </div>
    <div class="nav-item" onclick="showPage('analisis',this)">
      📊 Análisis
    </div>
    <div class="nav-item" onclick="showPage('reporte',this)">
      📄 Reportes
    </div>
  </div>
  
  <div class="nav-right">
    <div class="nav-dot"></div>
    <div class="nav-badge">👤 <?php echo htmlspecialchars($nombreUsuario); ?></div>
    
    <a href="../controladores/logout.php" class="btn btn-danger btn-sm" style="display: flex; align-items: center; gap: 8px; margin-left: 10px; border-radius: 0;">
      🚪 <span style="letter-spacing: 1px;">CERRAR SESIÓN</span>
    </a>
  </div>
</nav>
