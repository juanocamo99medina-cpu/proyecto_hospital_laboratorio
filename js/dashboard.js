/**
 * =========================================================================
 * LABSYS - DASHBOARD CORE LOGIC (PERSISTENT DELETE FIX)
 * =========================================================================
 */

let datos = [];          
let charts = {};         
let nextId = 100;
let editId = null;

async function cargarDesdeDB() {
  try {
    const res = await fetch('../controladores/obtener_datos_lab.php');
    const data = await res.json();
    if(Array.isArray(data)) {
      datos = data;
      renderAll();
      if(document.getElementById('page-analisis').classList.contains('active')) initCharts(true);
    }
  } catch (e) {
    console.error("Error carga:", e);
    datos = [{id:1,nombre:"Error DB",historia:"HC-001",edad:20,tipo:"Sangre",fecha:"2024-03-10",estado:"Normal"}];
    renderAll();
  }
}

/**
 * BORRAR REGISTRO: Ahora elimina de MySQL de forma permanente.
 */
function borrarFila(id) {
  showSA('warn', '¿ELIMINAR EXAMEN?', 'Esta acción borrará el registro de la base de datos MySQL de forma permanente.', '🗑️', async () => {
    try {
      const fd = new FormData();
      fd.append('id', id);

      const response = await fetch('../controladores/borrar_examen.php', {
        method: 'POST',
        body: fd
      });
      const resJson = await response.json();

      if(resJson.status === 'success') {
        const oIdx = datos.findIndex(d => d.id == id);
        if(oIdx > -1) datos.splice(oIdx, 1);
        renderTabla(datos);
        showSA('success', 'Eliminado', 'El registro ha sido borrado de la base de datos.', '✅');
      } else {
        showSA('error', 'Fallo', resJson.message, '❌');
      }
    } catch (e) {
      console.error("Error al borrar:", e);
      showSA('error', 'Error Red', 'No se pudo conectar con el servidor para borrar.', '🛑');
    }
  });
}

function renderAll() {
  renderTabla(datos);
  renderReporte(datos);
}

function showPage(name, el) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  const target = document.getElementById('page-' + name);
  if(target) target.classList.add('active');
  if(el) el.classList.add('active');
  if(name === 'listado') cargarDesdeDB();
  if(name === 'analisis') setTimeout(() => initCharts(true), 100); 
  if(name === 'reporte') renderReporte(datos);
  window.scrollTo(0,0);
}

function renderTabla(list) {
  const tb = document.getElementById('tabla-body'); if(!tb) return;
  tb.innerHTML = '';
  list.forEach((r,i) => {
    const bCls = r.estado === 'Normal' || r.estado === 'Listo' ? 'badge-green' : 'badge-blue';
    tb.innerHTML += `<tr><td>${i+1}</td><td><strong>${r.nombre}</strong></td><td>${r.historia}</td><td>${r.edad}</td><td><span class="badge badge-blue">${r.tipo}</span></td><td>${r.medico}</td><td>${r.fecha}</td><td><span class="badge ${bCls}">${r.estado}</span></td><td><div style="display:flex;gap:4px"><button class="btn btn-outline btn-sm" onclick="editarFila(${r.id})">✏️</button><button class="btn btn-danger btn-sm" onclick="borrarFila(${r.id})">🗑️</button></div></td></tr>`;
  });
}

// ... Resto de funciones sincronizadas (initCharts, guardar, etc.) ...
function initCharts(f = false) {
  const ctB = document.getElementById('chart-burbuja'); if(!ctB || !datos.length) return;
  if(f){ Object.values(charts).forEach(c => { if(c) c.destroy(); }); charts = {}; }
  if(Object.keys(charts).length > 0 && !f) return;
  const gCl = 'rgba(30,46,74,0.2)', tCl = '#7a9cc0';
  const tM = {}, eM = {}, fM = {}; 
  datos.forEach(d => { tM[d.tipo]=(tM[d.tipo]||0)+1; eM[d.estado]=(eM[d.estado]||0)+1; fM[d.fecha]=(fM[d.fecha]||0)+1; });
  const sF = Object.keys(fM).sort();
  charts.burbuja = new Chart(ctB, { type:'bubble', data:{ datasets:[{ label:'Edad', data:datos.map(d=>({x:d.edad,y:Math.floor(Math.random()*10),r:8})), backgroundColor:'rgba(0,212,255,0.4)' }] }, options:{responsive:true,maintainAspectRatio:false} });
  charts.radar = new Chart(document.getElementById('chart-radar'), { type:'doughnut', data:{ labels:Object.keys(tM), datasets:[{ data:Object.values(tM), backgroundColor:['#00d4ff','#00ff9d','#ff6b35'] }] }, options:{responsive:true,maintainAspectRatio:false,cutout:'70%'} });
  charts.lineas = new Chart(document.getElementById('chart-lineas'), { type:'line', data:{ labels:sF, datasets:[{ label:'Muestras', data:sF.map(f=>fM[f]), borderColor:'#ff6b35', tension:0.4 }] }, options:{responsive:true,maintainAspectRatio:false} });
}

async function guardarRegistro() {
  const n = document.getElementById('f-nombre').value, t = document.getElementById('f-tipo').value;
  if(!n || !t) return showSA('warn','Incompleto','Faltan datos','⚠️');
  const fd = new FormData(); fd.append('tipo',t); fd.append('estado',document.getElementById('f-estado').value); fd.append('fecha',document.getElementById('f-fecha').value || new Date().toISOString().split('T')[0]);
  try {
    const r = await fetch('../controladores/guardar_examen.php', { method:'POST', body:fd });
    const res = await r.json();
    if(res.status === 'success') { showSA('success','Éxito','Sincronizado','✅', () => { limpiarForm(); showPage('listado',null); }); }
  } catch(e) { showSA('error','Fallo','Error red','🛑'); }
}

function renderReporte(list) {
  const tb = document.getElementById('report-tbody'); if(!tb) return; tb.innerHTML = '';
  document.getElementById('r-total').textContent = list.length;
  document.getElementById('r-fecha').textContent = new Date().toLocaleDateString();
  list.forEach((r,i) => {
    tb.innerHTML += `<tr><td style="padding:12px">${i+1}</td><td style="padding:12px"><strong>${r.nombre}</strong></td><td style="padding:12px">${r.historia}</td><td style="padding:12px">${r.tipo}</td><td style="padding:12px">${r.medico}</td><td style="padding:12px">${r.fecha}</td><td style="padding:12px"><strong>${r.estado}</strong></td></tr>`;
  });
}

function showSA(t,ti,m,i,cb){ const o=document.getElementById('sa-overlay'); document.getElementById('sa-box').className='sa-box sa-'+t; document.getElementById('sa-title').textContent=ti; document.getElementById('sa-msg').textContent=m; document.getElementById('sa-icon').textContent=i; document.getElementById('sa-actions').innerHTML=`<button class="btn btn-primary" onclick="closeSA(true)">ACEPTAR</button>`; window._saCallback=cb; o.classList.add('show'); }
function closeSA(r){ document.getElementById('sa-overlay').classList.remove('show'); if(r&&window._saCallback)window._saCallback(); }
function limpiarForm(){ ['f-nombre','f-historia','f-edad','f-medico','f-fecha','f-obs'].forEach(id=>{const el=document.getElementById(id);if(el)el.value='';}); editId=null; }
function editarFila(id){ const r=datos.find(d=>d.id==id); if(!r)return; editId=id; document.getElementById('f-nombre').value=r.nombre; document.getElementById('f-edad').value=r.edad; document.getElementById('f-tipo').value=r.tipo; document.getElementById('f-estado').value=r.estado; showPage('agregar',null); }
function imprimirReporte(){ window.print(); }

document.addEventListener('DOMContentLoaded', () => { 
  if(document.getElementById('f-fecha')) document.getElementById('f-fecha').value = new Date().toISOString().split('T')[0];
  cargarDesdeDB(); 
});
