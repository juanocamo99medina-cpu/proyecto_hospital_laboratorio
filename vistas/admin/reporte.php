<?php
/**
 * Admin Reporte - Generación de informes HTML
 */
?>
<div class="page" id="page-reporte">
  <div class="section-title">Reporte Clínico — Laboratorio</div>
  <div class="report-container">
    <div class="report-topbar">
      <span style="font-size:0.7rem;color:var(--text2)">REPORTE OFICIAL DEL SISTEMA</span>
      <span style="flex:1"></span>
      <button class="btn btn-gris btn-sm" onclick="imprimirReporte()">🖨 Imprimir Reporte</button>
    </div>
    <div class="report-body" id="reporte-body">
      <div class="report-header-doc">
        <div>
          <div class="report-logo">LabSys<span>Sistema de Laboratorio Clínico</span></div>
          <div style="font-size:0.72rem;color:var(--text2);margin-top:8px;">Hospital General — Departamento de Laboratorio</div>
        </div>
        <div class="report-meta">
          <div>Fecha Emisión: <strong id="r-fecha"></strong></div>
          <div>Total Registros: <strong id="r-total">0</strong></div>
          <div>Estado: <span style="color:var(--accent2)">■ SINCRONIZADO</span></div>
        </div>
      </div>
      <input class="report-search" id="report-search" placeholder="🔍 Buscar en el historial de reportes..." oninput="filtrarReporte()">
      <table id="report-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Paciente</th>
            <th>Historia</th>
            <th>Tipo Examen</th>
            <th>Médico</th>
            <th>Fecha</th>
            <th>Resultado/Estado</th>
          </tr>
        </thead>
        <tbody id="report-tbody">
            <!-- Cargado por JS renderReporte -->
        </tbody>
      </table>
    </div>
  </div>
</div>
