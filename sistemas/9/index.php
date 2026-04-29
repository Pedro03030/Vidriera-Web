<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gimnasio PowerFit</title>
  <style>
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'Segoe UI',sans-serif;background:#0d0d0d;color:#f0f0f0;}
    header{background:linear-gradient(135deg,#ff6b00,#cc4400);padding:1.3rem 2rem;display:flex;align-items:center;justify-content:space-between;}
    header h1{font-size:1.6rem;font-weight:900;letter-spacing:.05em;}
    header p{font-size:.82rem;opacity:.8;}
    nav{background:#1a1a1a;display:flex;flex-wrap:wrap;border-bottom:1px solid rgba(255,107,0,.2);}
    nav button{background:none;border:none;color:rgba(255,255,255,.5);padding:.85rem 1.4rem;cursor:pointer;font-size:.88rem;transition:.2s;border-bottom:3px solid transparent;}
    nav button.active,nav button:hover{color:#ff6b00;border-bottom-color:#ff6b00;}
    .container{max-width:1050px;margin:2rem auto;padding:0 1rem;}
    .section{display:none;}.section.active{display:block;}
    .section-title{font-size:1.2rem;font-weight:700;color:#ff6b00;margin-bottom:1.2rem;}
    /* SOCIOS */
    .socios-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem;}
    .socio-card{background:#1a1a1a;border:1px solid rgba(255,107,0,.15);border-radius:12px;padding:1.2rem;transition:.2s;}
    .socio-card:hover{border-color:rgba(255,107,0,.4);transform:translateY(-2px);}
    .socio-avatar{width:50px;height:50px;background:linear-gradient(135deg,#ff6b00,#cc4400);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:.8rem;}
    .socio-name{font-weight:700;font-size:.95rem;margin-bottom:.2rem;}
    .socio-plan{font-size:.75rem;color:#ff6b00;margin-bottom:.3rem;}
    .socio-info{font-size:.78rem;color:rgba(255,255,255,.45);}
    .badge{display:inline-block;padding:.2rem .65rem;border-radius:20px;font-size:.7rem;font-weight:600;margin-top:.5rem;}
    .b-activo{background:rgba(82,183,136,.15);color:#52b788;}
    .b-vencido{background:rgba(255,107,0,.15);color:#ff6b00;}
    .b-pendiente{background:rgba(255,214,10,.1);color:#ffd60a;}
    /* CLASES */
    .clases-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1rem;}
    .clase-card{background:#1a1a1a;border:1px solid rgba(255,107,0,.15);border-radius:12px;padding:1.2rem;border-top:4px solid;}
    .clase-card.spinning{border-top-color:#ff6b00;}
    .clase-card.yoga{border-top-color:#52b788;}
    .clase-card.crossfit{border-top-color:#ff4444;}
    .clase-card.pilates{border-top-color:#a78bfa;}
    .clase-hora{font-size:.78rem;color:rgba(255,255,255,.45);margin-bottom:.4rem;}
    .clase-nombre{font-size:1rem;font-weight:700;margin-bottom:.3rem;}
    .clase-prof{font-size:.8rem;color:rgba(255,255,255,.5);margin-bottom:.5rem;}
    .clase-cupos{font-size:.78rem;}
    .cupos-ok{color:#52b788;}.cupos-pocos{color:#ffd60a;}.cupos-lleno{color:#ff4444;}
    .btn-inscribir{width:100%;margin-top:.8rem;padding:.5rem;background:rgba(255,107,0,.15);color:#ff6b00;border:1px solid rgba(255,107,0,.3);border-radius:8px;cursor:pointer;font-weight:600;font-size:.82rem;transition:.2s;}
    .btn-inscribir:hover{background:#ff6b00;color:white;}
    .btn-inscribir:disabled{opacity:.35;cursor:not-allowed;}
    /* RUTINAS */
    .rutina-card{background:#1a1a1a;border:1px solid rgba(255,107,0,.15);border-radius:12px;padding:1.2rem;margin-bottom:1rem;}
    .rutina-title{font-size:1rem;font-weight:700;color:#ff6b00;margin-bottom:.8rem;}
    .ejercicio-row{display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid rgba(255,255,255,.05);font-size:.85rem;}
    .ejercicio-row:last-child{border:none;}
    .ej-name{color:#f0f0f0;}
    .ej-config{color:rgba(255,255,255,.45);font-size:.78rem;}
    /* PAGOS */
    .pago-row{background:#1a1a1a;border-radius:10px;padding:.9rem 1.2rem;margin-bottom:.6rem;display:flex;justify-content:space-between;align-items:center;border-left:4px solid;}
    .pago-ok{border-left-color:#52b788;}.pago-pend{border-left-color:#ffd60a;}.pago-venc{border-left-color:#ff4444;}
    .pago-info h4{font-size:.9rem;margin-bottom:.2rem;}
    .pago-info p{font-size:.78rem;color:rgba(255,255,255,.4);}
    .pago-monto{font-weight:700;font-size:1rem;color:#ff6b00;}
  </style>
</head>
<body>
<header>
  <div><h1>💪 PowerFit Gimnasio</h1><p>Av. Libertador 890 · Abierto las 24hs</p></div>
  <span style="background:rgba(255,107,0,.15);color:#ff6b00;padding:.4rem .9rem;border-radius:20px;font-size:.8rem;font-weight:600;">Sistema de Gestión</span>
</header>
<nav>
  <button class="active" onclick="tab('socios',this)">👥 Socios</button>
  <button onclick="tab('clases',this)">🏋️ Clases de hoy</button>
  <button onclick="tab('rutinas',this)">📋 Rutinas</button>
  <button onclick="tab('pagos',this)">💳 Pagos</button>
</nav>
<div class="container">

  <!-- SOCIOS -->
  <div class="section active" id="s-socios">
    <p class="section-title">Socios registrados</p>
    <div class="socios-grid">
      <div class="socio-card"><div class="socio-avatar">💪</div><div class="socio-name">Lucas Martínez</div><div class="socio-plan">Plan Full — mensual</div><div class="socio-info">Vence: 30/04/2026</div><span class="badge b-activo">✔ Activo</span></div>
      <div class="socio-card"><div class="socio-avatar">🏃</div><div class="socio-name">Camila Rodríguez</div><div class="socio-plan">Plan Básico — mensual</div><div class="socio-info">Vence: 25/04/2026</div><span class="badge b-activo">✔ Activo</span></div>
      <div class="socio-card"><div class="socio-avatar">🧘</div><div class="socio-name">Tomás García</div><div class="socio-plan">Plan Yoga — mensual</div><div class="socio-info">Venció: 15/04/2026</div><span class="badge b-vencido">⚠ Vencido</span></div>
      <div class="socio-card"><div class="socio-avatar">⚡</div><div class="socio-name">Valentina López</div><div class="socio-plan">Plan Full — trimestral</div><div class="socio-info">Vence: 30/06/2026</div><span class="badge b-activo">✔ Activo</span></div>
      <div class="socio-card"><div class="socio-avatar">🔥</div><div class="socio-name">Ezequiel Torres</div><div class="socio-plan">Plan Crossfit — mensual</div><div class="socio-info">Pago pendiente</div><span class="badge b-pendiente">⏳ Pendiente</span></div>
      <div class="socio-card"><div class="socio-avatar">🏋️</div><div class="socio-name">Sofía Herrera</div><div class="socio-plan">Plan Full — anual</div><div class="socio-info">Vence: 01/12/2026</div><span class="badge b-activo">✔ Activo</span></div>
      <div class="socio-card"><div class="socio-avatar">💥</div><div class="socio-name">Nicolás Pérez</div><div class="socio-plan">Plan Básico — mensual</div><div class="socio-info">Venció: 10/04/2026</div><span class="badge b-vencido">⚠ Vencido</span></div>
      <div class="socio-card"><div class="socio-avatar">🎯</div><div class="socio-name">Lucía Fernández</div><div class="socio-plan">Plan Full — mensual</div><div class="socio-info">Vence: 22/04/2026</div><span class="badge b-activo">✔ Activo</span></div>
    </div>
  </div>

  <!-- CLASES -->
  <div class="section" id="s-clases">
    <p class="section-title">Clases de hoy — Lunes 19/04/2026</p>
    <div class="clases-grid">
      <div class="clase-card spinning"><div class="clase-hora">07:00 — 08:00</div><div class="clase-nombre">🚴 Spinning</div><div class="clase-prof">Prof. Rodrigo Vega</div><div class="clase-cupos cupos-pocos">⚡ 3 cupos disponibles</div><button class="btn-inscribir" onclick="inscribir(this)">Inscribirme</button></div>
      <div class="clase-card yoga"><div class="clase-hora">09:00 — 10:00</div><div class="clase-nombre">🧘 Yoga</div><div class="clase-prof">Prof. Marina Ortiz</div><div class="clase-cupos cupos-ok">✔ 12 cupos disponibles</div><button class="btn-inscribir" onclick="inscribir(this)">Inscribirme</button></div>
      <div class="clase-card crossfit"><div class="clase-hora">10:00 — 11:00</div><div class="clase-nombre">🔥 Crossfit</div><div class="clase-prof">Prof. Ariel Sosa</div><div class="clase-cupos cupos-lleno">✗ Sin cupos</div><button class="btn-inscribir" disabled>Completo</button></div>
      <div class="clase-card pilates"><div class="clase-hora">11:30 — 12:30</div><div class="clase-nombre">🌸 Pilates</div><div class="clase-prof">Prof. Claudia Méndez</div><div class="clase-cupos cupos-ok">✔ 8 cupos disponibles</div><button class="btn-inscribir" onclick="inscribir(this)">Inscribirme</button></div>
      <div class="clase-card spinning"><div class="clase-hora">18:00 — 19:00</div><div class="clase-nombre">🚴 Spinning nocturno</div><div class="clase-prof">Prof. Rodrigo Vega</div><div class="clase-cupos cupos-ok">✔ 10 cupos disponibles</div><button class="btn-inscribir" onclick="inscribir(this)">Inscribirme</button></div>
      <div class="clase-card crossfit"><div class="clase-hora">19:00 — 20:00</div><div class="clase-nombre">🔥 Crossfit nocturno</div><div class="clase-prof">Prof. Ariel Sosa</div><div class="clase-cupos cupos-pocos">⚡ 2 cupos disponibles</div><button class="btn-inscribir" onclick="inscribir(this)">Inscribirme</button></div>
    </div>
  </div>

  <!-- RUTINAS -->
  <div class="section" id="s-rutinas">
    <p class="section-title">Rutinas disponibles</p>
    <div class="rutina-card">
      <div class="rutina-title">💪 Rutina A — Tren superior (Lunes / Miércoles)</div>
      <div class="ejercicio-row"><span class="ej-name">Press de banca</span><span class="ej-config">4 series × 10 reps · 70kg</span></div>
      <div class="ejercicio-row"><span class="ej-name">Remo con barra</span><span class="ej-config">4 × 10 · 60kg</span></div>
      <div class="ejercicio-row"><span class="ej-name">Press militar</span><span class="ej-config">3 × 12 · 40kg</span></div>
      <div class="ejercicio-row"><span class="ej-name">Curl de bíceps</span><span class="ej-config">3 × 12 · 20kg</span></div>
      <div class="ejercicio-row"><span class="ej-name">Extensiones tríceps</span><span class="ej-config">3 × 15 · 15kg</span></div>
    </div>
    <div class="rutina-card">
      <div class="rutina-title">🦵 Rutina B — Tren inferior (Martes / Jueves)</div>
      <div class="ejercicio-row"><span class="ej-name">Sentadilla libre</span><span class="ej-config">4 × 8 · 80kg</span></div>
      <div class="ejercicio-row"><span class="ej-name">Prensa de piernas</span><span class="ej-config">4 × 12 · 120kg</span></div>
      <div class="ejercicio-row"><span class="ej-name">Peso muerto rumano</span><span class="ej-config">3 × 10 · 70kg</span></div>
      <div class="ejercicio-row"><span class="ej-name">Extensión cuádriceps</span><span class="ej-config">3 × 15 · 50kg</span></div>
      <div class="ejercicio-row"><span class="ej-name">Curl femoral</span><span class="ej-config">3 × 15 · 40kg</span></div>
    </div>
  </div>

  <!-- PAGOS -->
  <div class="section" id="s-pagos">
    <p class="section-title">Estado de pagos — Abril 2026</p>
    <div class="pago-row pago-ok"><div class="pago-info"><h4>Lucas Martínez — Plan Full</h4><p>Pagó: 01/04/2026 · Efectivo</p></div><div class="pago-monto">$18.500</div></div>
    <div class="pago-row pago-ok"><div class="pago-info"><h4>Camila Rodríguez — Plan Básico</h4><p>Pagó: 02/04/2026 · Transferencia</p></div><div class="pago-monto">$12.000</div></div>
    <div class="pago-row pago-venc"><div class="pago-info"><h4>Tomás García — Plan Yoga</h4><p>Venció sin pagar · 15/04/2026</p></div><div class="pago-monto">$10.500</div></div>
    <div class="pago-row pago-ok"><div class="pago-info"><h4>Valentina López — Plan Full (trimestral)</h4><p>Pagó: 01/04/2026 · Débito</p></div><div class="pago-monto">$52.000</div></div>
    <div class="pago-row pago-pend"><div class="pago-info"><h4>Ezequiel Torres — Plan Crossfit</h4><p>Pendiente de pago · Venció 19/04/2026</p></div><div class="pago-monto">$15.000</div></div>
    <div class="pago-row pago-ok"><div class="pago-info"><h4>Sofía Herrera — Plan Full (anual)</h4><p>Pagó: 01/01/2026 · Transferencia</p></div><div class="pago-monto">$180.000</div></div>
    <div class="pago-row pago-venc"><div class="pago-info"><h4>Nicolás Pérez — Plan Básico</h4><p>Venció sin pagar · 10/04/2026</p></div><div class="pago-monto">$12.000</div></div>
  </div>

</div>
<script>
function tab(id,btn){
  document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('nav button').forEach(b=>b.classList.remove('active'));
  document.getElementById('s-'+id).classList.add('active');
  btn.classList.add('active');
}
function inscribir(btn){
  btn.textContent='✔ Inscripto';
  btn.style.background='#52b788';
  btn.style.color='white';
  btn.style.borderColor='#52b788';
  btn.disabled=true;
}
</script>
</body>
</html>
