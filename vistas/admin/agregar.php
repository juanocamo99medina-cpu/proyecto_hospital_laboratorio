<?php
/**
 * Admin Agregar - Registro de muestras
 */
?>
<div class="page" id="page-agregar">
  <div style="max-width:680px;margin:0 auto;">
    <div class="section-title">Nueva Muestra de Sangre</div>
    <div class="form-container">
      <div class="form-grid">
        <div class="form-group">
          <label>Nombre del Paciente *</label>
          <input type="text" id="f-nombre" placeholder="Ej: Juan Pérez">
        </div>
        <div class="form-group">
          <label>Número de Historia</label>
          <input type="text" id="f-historia" placeholder="HC-00000">
        </div>
        <div class="form-group">
          <label>Edad *</label>
          <input type="number" id="f-edad" placeholder="25" min="0" max="120">
        </div>
        <div class="form-group">
          <label>Género</label>
          <select id="f-genero">
            <option value="">Seleccionar...</option>
            <option>Masculino</option>
            <option>Femenino</option>
            <option>Otro</option>
          </select>
        </div>
        <div class="form-group">
          <label>Tipo de Examen *</label>
          <select id="f-tipo">
            <option value="">Seleccionar...</option>
            <option>Examen de sangre</option>
            <option>Rayos X</option>
            <option>Pendientes</option>
            <option>Listos</option>
          </select>
        </div>
        <div class="form-group">
          <label>Estado</label>
          <select id="f-estado">
            <option>Pendiente</option>
            <option>En proceso</option>
            <option>Listo</option>
          </select>
        </div>
        <div class="form-group">
          <label>Médico Solicitante</label>
          <input type="text" id="f-medico" placeholder="Dr. Nombre Apellido">
        </div>
        <div class="form-group">
          <label>Fecha de Muestra</label>
          <input type="date" id="f-fecha">
        </div>
        <div class="form-group full">
          <label>Observaciones</label>
          <textarea id="f-obs" rows="3" placeholder="Notas adicionales sobre la muestra..."></textarea>
        </div>
      </div>
      <div class="form-actions">
        <button class="btn btn-primary" onclick="guardarRegistro()">💾 Guardar Registro</button>
        <button class="btn btn-outline" onclick="limpiarForm()">✕ Limpiar</button>
      </div>
    </div>
  </div>
</div>
