<?php
/**
 * Admin Inicio - Dashboard General
 */
?>
<div class="page active" id="page-inicio">
  <div class="hero">
    <div class="hero-label">// Hospital General — Módulo de Laboratorio</div>
    <h1>Sistema de<br>Laboratorio Clínico</h1>
    <p>Gestión integral de análisis de sangre, resultados y reportes para pacientes del hospital. Tecnología al servicio de la salud.</p>
  </div>
  
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-num">1,284</div>
      <div class="stat-label">Muestras Procesadas</div>
    </div>
    <div class="stat-card">
      <div class="stat-num">342</div>
      <div class="stat-label">Pacientes Activos</div>
    </div>
    <div class="stat-card">
      <div class="stat-num">97%</div>
      <div class="stat-label">Exactitud de Resultados</div>
    </div>
    <div class="stat-card">
      <div class="stat-num">48h</div>
      <div class="stat-label">Tiempo Promedio</div>
    </div>
  </div>

  <div style="max-width:900px;margin:0 auto;">
    <div class="section-title">Acceso Rápido</div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;">
      <div style="background:var(--surface);border:1px solid var(--border);padding:24px;text-align:center;cursor:pointer;" onclick="showPage('agregar',null)">
        <div style="font-size:2rem;margin-bottom:12px;">🧪</div>
        <div style="font-family:var(--font-display);font-weight:700;font-size:0.9rem;margin-bottom:6px;">Nueva Muestra</div>
        <div style="font-size:0.7rem;color:var(--text2);">Registrar examen</div>
      </div>
      <div style="background:var(--surface);border:1px solid var(--border);padding:24px;text-align:center;cursor:pointer;" onclick="showPage('listado',null)">
        <div style="font-size:2rem;margin-bottom:12px;">📋</div>
        <div style="font-family:var(--font-display);font-weight:700;font-size:0.9rem;margin-bottom:6px;">Ver Pacientes</div>
        <div style="font-size:0.7rem;color:var(--text2);">Listado completo</div>
      </div>
      <div style="background:var(--surface);border:1px solid var(--border);padding:24px;text-align:center;cursor:pointer;" onclick="showPage('analisis',null)">
        <div style="font-size:2rem;margin-bottom:12px;">📈</div>
        <div style="font-family:var(--font-display);font-weight:700;font-size:0.9rem;margin-bottom:6px;">Estadísticas</div>
        <div style="font-size:0.7rem;color:var(--text2);">Gráficas y análisis</div>
      </div>
      <div style="background:var(--surface);border:1px solid var(--border);padding:24px;text-align:center;cursor:pointer;" onclick="descargarPDF()">
        <div style="font-size:2rem;margin-bottom:12px;">📥</div>
        <div style="font-family:var(--font-display);font-weight:700;font-size:0.9rem;margin-bottom:6px;">Descargar PDF</div>
        <div style="font-size:0.7rem;color:var(--text2);">Reporte oficial</div>
      </div>
    </div>
  </div>
</div>
