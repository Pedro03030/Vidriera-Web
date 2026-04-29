<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veterinaria Patitas</title>
  <style>
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'Segoe UI',sans-serif;background:#f0faf4;color:#1b2d2a;}
    header{background:linear-gradient(135deg,#2d6a4f,#1b4332);color:white;padding:1.2rem 2rem;display:flex;align-items:center;justify-content:space-between;}
    header h1{font-size:1.5rem;}
    header p{font-size:.82rem;opacity:.8;}
    .tabs{background:#1b4332;display:flex;gap:0;}
    .tabs button{background:none;border:none;color:rgba(255,255,255,.65);padding:.8rem 1.4rem;cursor:pointer;font-size:.88rem;transition:.2s;}
    .tabs button.active,.tabs button:hover{background:#2d6a4f;color:white;}
    .container{max-width:1000px;margin:2rem auto;padding:0 1rem;}
    .section{display:none;} .section.active{display:block;}
    /* TURNOS */
    .turnos-grid{display:grid;gap:1rem;}
    .turno-card{background:white;border-radius:12px;padding:1.2rem;box-shadow:0 2px 12px rgba(0,0,0,.07);display:flex;align-items:center;gap:1.2rem;border-left:5px solid #2d6a4f;}
    .turno-card.urgente{border-left-color:#e63946;}
    .turno-card.pendiente{border-left-color:#ffd60a;}
    .turno-emoji{font-size:2.2rem;}
    .turno-info h4{font-size:1rem;margin-bottom:.2rem;}
    .turno-info p{font-size:.82rem;color:#6c757d;}
    .badge{display:inline-block;padding:.2rem .7rem;border-radius:20px;font-size:.72rem;font-weight:600;}
    .badge-ok{background:#d8f3dc;color:#1b4332;}
    .badge-urgente{background:#ffe5e8;color:#c1121f;}
    .badge-pendiente{background:#fff3cd;color:#856404;}
    /* PACIENTES */
    .pacientes-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem;}
    .paciente-card{background:white;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.07);transition:transform .2s;}
    .paciente-card:hover{transform:translateY(-3px);}
    .pac-img{height:120px;display:flex;align-items:center;justify-content:center;font-size:3.5rem;background:#e8f5e9;}
    .pac-body{padding:.9rem;}
    .pac-body h4{font-size:.95rem;margin-bottom:.2rem;}
    .pac-body p{font-size:.78rem;color:#6c757d;line-height:1.5;}
    /* STOCK */
    .stock-table{width:100%;border-collapse:collapse;background:white;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.07);}
    .stock-table th{background:#2d6a4f;color:white;padding:.8rem 1rem;text-align:left;font-size:.85rem;}
    .stock-table td{padding:.8rem 1rem;border-bottom:1px solid #f0f0f0;font-size:.88rem;}
    .stock-table tr:last-child td{border:none;}
    .stock-bajo{color:#e63946;font-weight:600;}
    .stock-ok{color:#2d6a4f;font-weight:600;}
    /* FORM */
    .form-card{background:white;border-radius:12px;padding:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,.07);max-width:500px;}
    .form-group{margin-bottom:1rem;}
    .form-group label{display:block;font-size:.8rem;font-weight:600;margin-bottom:.4rem;color:#2d6a4f;}
    .form-group input,.form-group select,.form-group textarea{width:100%;padding:.6rem .9rem;border:1px solid #dee2e6;border-radius:8px;font-size:.9rem;}
    .form-group input:focus,.form-group select:focus{outline:none;border-color:#2d6a4f;box-shadow:0 0 0 3px rgba(45,106,79,.1);}
    .btn{padding:.65rem 1.5rem;border:none;border-radius:8px;cursor:pointer;font-weight:600;font-size:.88rem;}
    .btn-primary{background:#2d6a4f;color:white;} .btn-primary:hover{background:#1b4332;}
    .section-title{font-size:1.2rem;font-weight:700;margin-bottom:1.2rem;color:#1b4332;}
  </style>
</head>
<body>
<header>
  <div><h1>🐾 Veterinaria Patitas Felices</h1><p>Dr. Carlos Méndez · Atención de 8:00 a 20:00</p></div>
  <span style="background:#d8f3dc;color:#1b4332;padding:.4rem .9rem;border-radius:20px;font-size:.8rem;font-weight:600;">Sistema de Gestión</span>
</header>
<div class="tabs">
  <button class="active" onclick="tab('turnos',this)">📅 Turnos de hoy</button>
  <button onclick="tab('pacientes',this)">🐶 Pacientes</button>
  <button onclick="tab('stock',this)">💊 Stock</button>
  <button onclick="tab('nuevo',this)">➕ Nuevo turno</button>
</div>
<div class="container">

  <!-- TURNOS -->
  <div class="section active" id="s-turnos">
    <p class="section-title">Turnos del día — Lunes 19/04/2026</p>
    <div class="turnos-grid">
      <div class="turno-card"><div class="turno-emoji">🐕</div><div class="turno-info"><h4>Max — Labrador, 3 años</h4><p>09:00 · Dueño: Juan Pérez · Vacunación anual</p><span class="badge badge-ok">Atendido</span></div></div>
      <div class="turno-card urgente"><div class="turno-emoji">🐈</div><div class="turno-info"><h4>Luna — Gata persa, 5 años</h4><p>10:30 · Dueño: Ana Gómez · Vómitos frecuentes</p><span class="badge badge-urgente">Urgente</span></div></div>
      <div class="turno-card pendiente"><div class="turno-emoji">🐇</div><div class="turno-info"><h4>Pelusa — Conejo, 1 año</h4><p>11:00 · Dueño: Martina López · Control general</p><span class="badge badge-pendiente">En espera</span></div></div>
      <div class="turno-card"><div class="turno-emoji">🐕</div><div class="turno-info"><h4>Rocky — Rottweiler, 7 años</h4><p>12:00 · Dueño: Carlos Ruiz · Revisión de cadera</p><span class="badge badge-pendiente">En espera</span></div></div>
      <div class="turno-card"><div class="turno-emoji">🦜</div><div class="turno-info"><h4>Perico — Loro, 4 años</h4><p>14:00 · Dueño: Sofía Torres · Revisión de pico</p><span class="badge badge-pendiente">En espera</span></div></div>
      <div class="turno-card"><div class="turno-emoji">🐈</div><div class="turno-info"><h4>Nube — Gato siamés, 2 años</h4><p>15:30 · Dueño: Diego Fernández · Castración</p><span class="badge badge-pendiente">En espera</span></div></div>
    </div>
  </div>

  <!-- PACIENTES -->
  <div class="section" id="s-pacientes">
    <p class="section-title">Pacientes registrados</p>
    <div class="pacientes-grid">
      <div class="paciente-card"><div class="pac-img">🐕</div><div class="pac-body"><h4>Max</h4><p>Labrador · 3 años<br>Dueño: Juan Pérez<br>Última visita: 15/03/2026<br><span class="badge badge-ok">Al día</span></p></div></div>
      <div class="paciente-card"><div class="pac-img">🐈</div><div class="pac-body"><h4>Luna</h4><p>Gata persa · 5 años<br>Dueño: Ana Gómez<br>Última visita: 10/04/2026<br><span class="badge badge-urgente">Seguimiento</span></p></div></div>
      <div class="paciente-card"><div class="pac-img">🐇</div><div class="pac-body"><h4>Pelusa</h4><p>Conejo · 1 año<br>Dueño: Martina López<br>Última visita: 01/03/2026<br><span class="badge badge-ok">Al día</span></p></div></div>
      <div class="paciente-card"><div class="pac-img">🐕</div><div class="pac-body"><h4>Rocky</h4><p>Rottweiler · 7 años<br>Dueño: Carlos Ruiz<br>Última visita: 20/02/2026<br><span class="badge badge-pendiente">Control pend.</span></p></div></div>
      <div class="paciente-card"><div class="pac-img">🦜</div><div class="pac-body"><h4>Perico</h4><p>Loro · 4 años<br>Dueño: Sofía Torres<br>Última visita: 05/04/2026<br><span class="badge badge-ok">Al día</span></p></div></div>
      <div class="paciente-card"><div class="pac-img">🐈</div><div class="pac-body"><h4>Nube</h4><p>Siamés · 2 años<br>Dueño: Diego Fernández<br>Última visita: 12/04/2026<br><span class="badge badge-ok">Al día</span></p></div></div>
    </div>
  </div>

  <!-- STOCK -->
  <div class="section" id="s-stock">
    <p class="section-title">Inventario de medicamentos y productos</p>
    <table class="stock-table">
      <thead><tr><th>Producto</th><th>Categoría</th><th>Stock</th><th>Precio</th><th>Estado</th></tr></thead>
      <tbody>
        <tr><td>Vacuna Antirrábica</td><td>Vacunas</td><td>12</td><td>$4.500</td><td class="stock-ok">✔ OK</td></tr>
        <tr><td>Amoxicilina 250mg</td><td>Antibióticos</td><td>3</td><td>$1.200</td><td class="stock-bajo">⚠ Bajo</td></tr>
        <tr><td>Antipulgas Frontline</td><td>Antiparasitarios</td><td>20</td><td>$3.800</td><td class="stock-ok">✔ OK</td></tr>
        <tr><td>Suero fisiológico 500ml</td><td>Soluciones</td><td>2</td><td>$800</td><td class="stock-bajo">⚠ Bajo</td></tr>
        <tr><td>Collar isabelino M</td><td>Accesorios</td><td>8</td><td>$1.500</td><td class="stock-ok">✔ OK</td></tr>
        <tr><td>Jeringa 5ml</td><td>Insumos</td><td>50</td><td>$150</td><td class="stock-ok">✔ OK</td></tr>
        <tr><td>Alimento RC adulto 3kg</td><td>Alimentos</td><td>5</td><td>$9.200</td><td class="stock-ok">✔ OK</td></tr>
        <tr><td>Desparasitante oral</td><td>Antiparasitarios</td><td>1</td><td>$2.100</td><td class="stock-bajo">⚠ Bajo</td></tr>
      </tbody>
    </table>
  </div>

  <!-- NUEVO TURNO -->
  <div class="section" id="s-nuevo">
    <p class="section-title">Registrar nuevo turno</p>
    <div class="form-card">
      <div class="form-group"><label>Nombre de la mascota</label><input type="text" placeholder="Ej: Firulais"></div>
      <div class="form-group"><label>Especie</label><select><option>Perro</option><option>Gato</option><option>Conejo</option><option>Ave</option><option>Otro</option></select></div>
      <div class="form-group"><label>Nombre del dueño</label><input type="text" placeholder="Nombre completo"></div>
      <div class="form-group"><label>Teléfono</label><input type="tel" placeholder="Ej: 2257-123456"></div>
      <div class="form-group"><label>Fecha y hora</label><input type="datetime-local"></div>
      <div class="form-group"><label>Motivo de consulta</label><textarea rows="3" placeholder="Describí el motivo…"></textarea></div>
      <button class="btn btn-primary" onclick="guardarTurno()">Registrar turno</button>
      <div id="msg-turno" style="margin-top:.8rem;font-size:.85rem;color:#2d6a4f;"></div>
    </div>
  </div>

</div>
<script>
function tab(id, btn) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.tabs button').forEach(b => b.classList.remove('active'));
  document.getElementById('s-'+id).classList.add('active');
  btn.classList.add('active');
}
function guardarTurno() {
  document.getElementById('msg-turno').textContent = '✔ Turno registrado correctamente.';
  setTimeout(() => document.getElementById('msg-turno').textContent = '', 3000);
}
</script>
</body>
</html>
