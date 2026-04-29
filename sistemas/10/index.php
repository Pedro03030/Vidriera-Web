<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurante La Parrilla</title>
  <style>
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'Segoe UI',sans-serif;background:#1a0a00;color:#f5f0e8;}
    header{background:linear-gradient(135deg,#8b1a1a,#5c0a0a);padding:1.5rem 2rem;text-align:center;border-bottom:3px solid #c8a96e;}
    header h1{font-size:2rem;color:#f5d08a;letter-spacing:.05em;}
    header p{color:rgba(245,240,232,.6);font-size:.85rem;margin-top:.3rem;}
    nav{background:#2d1500;display:flex;justify-content:center;gap:0;border-bottom:1px solid rgba(200,169,110,.2);}
    nav button{background:none;border:none;color:rgba(245,240,232,.6);padding:.9rem 1.6rem;cursor:pointer;font-size:.88rem;transition:.2s;border-bottom:3px solid transparent;}
    nav button.active,nav button:hover{color:#f5d08a;border-bottom-color:#c8a96e;}
    .container{max-width:1050px;margin:2rem auto;padding:0 1rem;}
    .section{display:none;}.section.active{display:block;}
    .section-title{font-size:1.3rem;font-weight:700;color:#f5d08a;margin-bottom:1.2rem;display:flex;align-items:center;gap:.5rem;}
    /* MENU */
    .menu-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1rem;}
    .menu-card{background:#2d1500;border:1px solid rgba(200,169,110,.15);border-radius:14px;overflow:hidden;transition:transform .2s,border-color .2s;}
    .menu-card:hover{transform:translateY(-4px);border-color:rgba(200,169,110,.4);}
    .menu-img{height:140px;display:flex;align-items:center;justify-content:center;font-size:4rem;background:rgba(0,0,0,.3);}
    .menu-body{padding:1rem;}
    .menu-body h4{color:#f5d08a;font-size:1rem;margin-bottom:.3rem;}
    .menu-body p{font-size:.8rem;color:rgba(245,240,232,.55);margin-bottom:.7rem;line-height:1.5;}
    .menu-price{font-size:1.15rem;font-weight:700;color:#c8a96e;}
    .btn-pedir{width:100%;margin-top:.7rem;padding:.5rem;background:#8b1a1a;color:#f5d08a;border:1px solid rgba(200,169,110,.3);border-radius:8px;cursor:pointer;font-weight:600;font-size:.85rem;transition:.2s;}
    .btn-pedir:hover{background:#a82020;}
    /* MESAS */
    .mesas-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:1rem;}
    .mesa-card{background:#2d1500;border:2px solid;border-radius:12px;padding:1.2rem;text-align:center;cursor:pointer;transition:.2s;}
    .mesa-libre{border-color:#2d6a4f;}.mesa-ocupada{border-color:#8b1a1a;}.mesa-reservada{border-color:#856404;}
    .mesa-card:hover{transform:scale(1.03);}
    .mesa-num{font-size:1.5rem;font-weight:700;color:#f5d08a;}
    .mesa-estado{font-size:.78rem;margin-top:.4rem;}
    .mesa-libre .mesa-estado{color:#52b788;}
    .mesa-ocupada .mesa-estado{color:#e05252;}
    .mesa-reservada .mesa-estado{color:#ffd60a;}
    .mesa-cap{font-size:.75rem;color:rgba(245,240,232,.4);margin-top:.2rem;}
    /* PEDIDOS */
    .pedido-row{background:#2d1500;border:1px solid rgba(200,169,110,.15);border-radius:10px;padding:1rem 1.2rem;margin-bottom:.7rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;}
    .pedido-info h4{color:#f5d08a;font-size:.95rem;margin-bottom:.2rem;}
    .pedido-info p{font-size:.8rem;color:rgba(245,240,232,.5);}
    .badge{padding:.25rem .75rem;border-radius:20px;font-size:.72rem;font-weight:600;}
    .b-prep{background:rgba(200,169,110,.15);color:#c8a96e;}
    .b-list{background:rgba(82,183,136,.15);color:#52b788;}
    .b-ent{background:rgba(45,106,79,.2);color:#52b788;}
    /* RESERVAS */
    .form-card{background:#2d1500;border:1px solid rgba(200,169,110,.15);border-radius:12px;padding:1.5rem;max-width:480px;}
    .form-group{margin-bottom:1rem;}
    .form-group label{display:block;font-size:.78rem;font-weight:600;color:#c8a96e;margin-bottom:.4rem;text-transform:uppercase;letter-spacing:.05em;}
    .form-group input,.form-group select{width:100%;padding:.65rem .9rem;background:#1a0a00;border:1px solid rgba(200,169,110,.2);border-radius:8px;color:#f5f0e8;font-size:.9rem;}
    .form-group input:focus,.form-group select:focus{outline:none;border-color:#c8a96e;}
    .btn-res{padding:.7rem 1.8rem;background:#8b1a1a;color:#f5d08a;border:1px solid rgba(200,169,110,.3);border-radius:8px;cursor:pointer;font-weight:600;}
    .btn-res:hover{background:#a82020;}
    .cat-label{font-size:.75rem;font-weight:700;color:rgba(200,169,110,.6);letter-spacing:.1em;text-transform:uppercase;margin:1.5rem 0 .7rem;border-top:1px solid rgba(200,169,110,.1);padding-top:1rem;}
  </style>
</head>
<body>
<header>
  <h1>🥩 La Parrilla Argentina</h1>
  <p>Parrillas artesanales desde 1987 · Ruta 2 km 45, Mar del Plata</p>
</header>
<nav>
  <button class="active" onclick="tab('menu',this)">🍽 Menú</button>
  <button onclick="tab('mesas',this)">🪑 Mesas</button>
  <button onclick="tab('pedidos',this)">📋 Pedidos activos</button>
  <button onclick="tab('reservas',this)">📅 Reservar mesa</button>
</nav>
<div class="container">

  <!-- MENU -->
  <div class="section active" id="s-menu">
    <p class="section-title">🍽 Carta del día</p>
    <div class="cat-label">Entradas</div>
    <div class="menu-grid">
      <div class="menu-card"><div class="menu-img">🥗</div><div class="menu-body"><h4>Ensalada mixta</h4><p>Lechuga, tomate, cebolla, zanahoria y olivas</p><div class="menu-price">$3.200</div><button class="btn-pedir" onclick="pedido(this,'Ensalada mixta')">Pedir</button></div></div>
      <div class="menu-card"><div class="menu-img">🧀</div><div class="menu-body"><h4>Tabla de quesos</h4><p>Brie, provolone y mozzarella con mermelada de tomate</p><div class="menu-price">$5.800</div><button class="btn-pedir" onclick="pedido(this,'Tabla de quesos')">Pedir</button></div></div>
    </div>
    <div class="cat-label">Parrilla</div>
    <div class="menu-grid">
      <div class="menu-card"><div class="menu-img">🥩</div><div class="menu-body"><h4>Asado de tira</h4><p>800g de asado a la parrilla con chimichurri casero</p><div class="menu-price">$12.500</div><button class="btn-pedir" onclick="pedido(this,'Asado de tira')">Pedir</button></div></div>
      <div class="menu-card"><div class="menu-img">🍖</div><div class="menu-body"><h4>Vacío a las brasas</h4><p>Vacío entero con papas al rescoldo</p><div class="menu-price">$14.800</div><button class="btn-pedir" onclick="pedido(this,'Vacío a las brasas')">Pedir</button></div></div>
      <div class="menu-card"><div class="menu-img">🐄</div><div class="menu-body"><h4>Bife de chorizo</h4><p>400g, jugoso, con guarnición a elección</p><div class="menu-price">$11.200</div><button class="btn-pedir" onclick="pedido(this,'Bife de chorizo')">Pedir</button></div></div>
      <div class="menu-card"><div class="menu-img">🌭</div><div class="menu-body"><h4>Chorizo + morcilla</h4><p>Porción de chorizo criollo y morcilla con pan</p><div class="menu-price">$6.400</div><button class="btn-pedir" onclick="pedido(this,'Chorizo + morcilla')">Pedir</button></div></div>
    </div>
    <div class="cat-label">Bebidas</div>
    <div class="menu-grid">
      <div class="menu-card"><div class="menu-img">🍷</div><div class="menu-body"><h4>Vino Malbec botella</h4><p>Mendoza, Bodega Trapiche 2022</p><div class="menu-price">$9.500</div><button class="btn-pedir" onclick="pedido(this,'Vino Malbec')">Pedir</button></div></div>
      <div class="menu-card"><div class="menu-img">🍺</div><div class="menu-body"><h4>Cerveza artesanal</h4><p>Rubia o negra, 1 litro de jarra</p><div class="menu-price">$4.200</div><button class="btn-pedir" onclick="pedido(this,'Cerveza artesanal')">Pedir</button></div></div>
    </div>
    <div id="msg-pedir" style="position:fixed;bottom:1.5rem;left:50%;transform:translateX(-50%);background:#2d6a4f;color:white;padding:.6rem 1.4rem;border-radius:20px;font-size:.85rem;display:none;"></div>
  </div>

  <!-- MESAS -->
  <div class="section" id="s-mesas">
    <p class="section-title">🪑 Estado de mesas</p>
    <div class="mesas-grid" id="mesas-grid"></div>
  </div>

  <!-- PEDIDOS -->
  <div class="section" id="s-pedidos">
    <p class="section-title">📋 Pedidos en curso</p>
    <div class="pedido-row"><div class="pedido-info"><h4>Mesa 3 — Asado de tira × 2</h4><p>Ingresó: 20:15 · Mozo: Ramiro</p></div><span class="badge b-prep">En preparación</span></div>
    <div class="pedido-row"><div class="pedido-info"><h4>Mesa 7 — Bife de chorizo × 1 + Ensalada × 2</h4><p>Ingresó: 20:30 · Mozo: Valeria</p></div><span class="badge b-list">Listo para servir</span></div>
    <div class="pedido-row"><div class="pedido-info"><h4>Mesa 1 — Vacío a las brasas × 3</h4><p>Ingresó: 19:50 · Mozo: Ramiro</p></div><span class="badge b-ent">Entregado</span></div>
    <div class="pedido-row"><div class="pedido-info"><h4>Mesa 5 — Chorizo + morcilla × 4</h4><p>Ingresó: 20:45 · Mozo: Valeria</p></div><span class="badge b-prep">En preparación</span></div>
    <div class="pedido-row"><div class="pedido-info"><h4>Mesa 2 — Tabla de quesos × 1 + Vino × 2</h4><p>Ingresó: 20:00 · Mozo: Ramiro</p></div><span class="badge b-list">Listo para servir</span></div>
  </div>

  <!-- RESERVAS -->
  <div class="section" id="s-reservas">
    <p class="section-title">📅 Nueva reserva</p>
    <div class="form-card">
      <div class="form-group"><label>Nombre</label><input type="text" placeholder="Nombre del titular"></div>
      <div class="form-group"><label>Teléfono</label><input type="tel" placeholder="Ej: 223-4567890"></div>
      <div class="form-group"><label>Fecha</label><input type="date"></div>
      <div class="form-group"><label>Hora</label><select><option>20:00</option><option>20:30</option><option>21:00</option><option>21:30</option><option>22:00</option></select></div>
      <div class="form-group"><label>Cantidad de personas</label><select><option>2</option><option>4</option><option>6</option><option>8</option><option>10+</option></select></div>
      <button class="btn-res" onclick="reservar()">Confirmar reserva</button>
      <div id="msg-res" style="margin-top:.8rem;font-size:.85rem;color:#52b788;"></div>
    </div>
  </div>

</div>
<script>
const mesaData = [
  {n:1,estado:'ocupada',cap:4},{n:2,estado:'ocupada',cap:2},{n:3,estado:'ocupada',cap:6},
  {n:4,estado:'libre',cap:4},{n:5,estado:'ocupada',cap:4},{n:6,estado:'libre',cap:2},
  {n:7,estado:'ocupada',cap:8},{n:8,estado:'reservada',cap:4},{n:9,estado:'libre',cap:6},
  {n:10,estado:'libre',cap:4},{n:11,estado:'reservada',cap:2},{n:12,estado:'libre',cap:4},
];
function tab(id,btn){
  document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('nav button').forEach(b=>b.classList.remove('active'));
  document.getElementById('s-'+id).classList.add('active');
  btn.classList.add('active');
  if(id==='mesas') renderMesas();
}
function renderMesas(){
  const labels={libre:'🟢 Libre',ocupada:'🔴 Ocupada',reservada:'🟡 Reservada'};
  document.getElementById('mesas-grid').innerHTML = mesaData.map(m=>`
    <div class="mesa-card mesa-${m.estado}" onclick="clickMesa(${m.n},'${m.estado}')">
      <div class="mesa-num">Mesa ${m.n}</div>
      <div class="mesa-estado">${labels[m.estado]}</div>
      <div class="mesa-cap">Capacidad: ${m.cap} personas</div>
    </div>`).join('');
}
function clickMesa(n, estado){
  if(estado==='libre') alert(`Mesa ${n}: Libre ✔\nPodés asignarla a un cliente.`);
  else if(estado==='ocupada') alert(`Mesa ${n}: Ocupada 🔴\nHay clientes en la mesa.`);
  else alert(`Mesa ${n}: Reservada 🟡\nTiene una reserva pendiente.`);
}
function pedido(btn, nombre){
  const msg = document.getElementById('msg-pedir');
  msg.textContent = `✔ ${nombre} agregado al pedido`;
  msg.style.display='block';
  setTimeout(()=>msg.style.display='none',2000);
}
function reservar(){
  document.getElementById('msg-res').textContent='✔ Reserva registrada correctamente.';
  setTimeout(()=>document.getElementById('msg-res').textContent='',3000);
}
</script>
</body>
</html>
