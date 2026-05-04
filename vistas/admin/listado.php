<?php
/**
 * Admin Listado - Gestión de pacientes
 */
?>
<div class="page" id="page-listado">
  <div class="section-title">Listado de Pacientes</div>
  <div class="table-container">
    <div class="table-header">
      <input class="table-search" id="buscador" placeholder="🔍 Buscar paciente, examen o estado..." oninput="filtrarTabla()">
      <button class="btn btn-primary btn-sm" onclick="showPage('agregar',null)">+ Nueva Muestra</button>
      <button class="btn btn-outline btn-sm" onclick="showPage('reporte',null)">📄 Ver Reporte</button>
    </div>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Paciente</th>
          <th>Historia</th>
          <th>Edad</th>
          <th>Tipo de Examen</th>
          <th>Médico</th>
          <th>Fecha</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody id="tabla-body">
        <!-- Generado por JavaScript dinámicamente -->
      </tbody>
    </table>
  </div>
</div>
