<?php
/**
 * Admin Analisis - Estadísticas dinámicas del Laboratorio
 */
?>
<div class="page" id="page-analisis">
  <div class="section-title">Panel de Análisis Clínico</div>
  <div class="charts-grid">
    <div class="chart-card">
      <div class="chart-title">Distribución Demográfica</div>
      <div class="chart-subtitle">Edad de Pacientes</div>
      <div class="chart-wrap"><canvas id="chart-burbuja"></canvas></div>
    </div>
    <div class="chart-card">
      <div class="chart-title">Servicios Requeridos</div>
      <div class="chart-subtitle">Gráfica de Dona</div>
      <div class="chart-wrap"><canvas id="chart-radar"></canvas></div>
    </div>
    <div class="chart-card">
      <div class="chart-title">Volumen de Actividad</div>
      <div class="chart-subtitle">Flujo por Fechas</div>
      <div class="chart-wrap"><canvas id="chart-lineas"></canvas></div>
    </div>
  </div>
</div>
