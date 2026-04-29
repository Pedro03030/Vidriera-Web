<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Librería El Saber</title>
  <style>
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'Segoe UI',sans-serif;background:#faf8f3;color:#2c2416;}
    header{background:linear-gradient(135deg,#3d2b1f,#5c3d2e);color:#f5f0e8;padding:1.2rem 2rem;display:flex;align-items:center;justify-content:space-between;}
    header h1{font-size:1.5rem;}
    header p{font-size:.82rem;opacity:.7;}
    .search-bar{background:#2c1a0e;padding:.8rem 2rem;display:flex;gap:.7rem;align-items:center;}
    .search-bar input{flex:1;padding:.6rem 1rem;border:none;border-radius:8px;background:rgba(255,255,255,.08);color:#f5f0e8;font-size:.9rem;}
    .search-bar input::placeholder{color:rgba(245,240,232,.35);}
    .search-bar input:focus{outline:none;background:rgba(255,255,255,.13);}
    .search-bar select{padding:.6rem .9rem;border:none;border-radius:8px;background:rgba(255,255,255,.08);color:#f5f0e8;font-size:.85rem;}
    nav{background:#3d2b1f;display:flex;gap:0;flex-wrap:wrap;}
    nav button{background:none;border:none;color:rgba(245,240,232,.6);padding:.75rem 1.3rem;cursor:pointer;font-size:.85rem;transition:.2s;}
    nav button.active,nav button:hover{background:#5c3d2e;color:#f5d08a;}
    .container{max-width:1100px;margin:2rem auto;padding:0 1rem;}
    .section{display:none;}.section.active{display:block;}
    .section-title{font-size:1.2rem;font-weight:700;color:#3d2b1f;margin-bottom:1.2rem;}
    /* LIBROS */
    .libros-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1.2rem;}
    .libro-card{background:white;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.08);transition:transform .2s;}
    .libro-card:hover{transform:translateY(-4px);}
    .libro-cover{height:160px;display:flex;align-items:center;justify-content:center;font-size:3.5rem;}
    .libro-body{padding:.9rem;}
    .libro-title{font-size:.92rem;font-weight:700;color:#2c2416;margin-bottom:.2rem;line-height:1.3;}
    .libro-autor{font-size:.78rem;color:#7a6652;margin-bottom:.3rem;}
    .libro-cat{font-size:.7rem;background:#f0e8d8;color:#5c3d2e;padding:.15rem .6rem;border-radius:20px;display:inline-block;margin-bottom:.5rem;}
    .libro-price{font-size:1rem;font-weight:700;color:#5c3d2e;}
    .libro-stock{font-size:.72rem;color:#aaa;margin-top:.2rem;}
    .btn-comprar{width:100%;margin-top:.7rem;padding:.48rem;background:#3d2b1f;color:#f5d08a;border:none;border-radius:8px;cursor:pointer;font-size:.82rem;font-weight:600;transition:.2s;}
    .btn-comprar:hover{background:#5c3d2e;}
    /* VENTAS */
    .venta-row{background:white;border-radius:10px;padding:1rem 1.2rem;margin-bottom:.6rem;box-shadow:0 1px 8px rgba(0,0,0,.06);display:flex;justify-content:space-between;align-items:center;}
    .venta-info h4{font-size:.92rem;color:#2c2416;margin-bottom:.2rem;}
    .venta-info p{font-size:.78rem;color:#aaa;}
    .venta-total{font-weight:700;color:#3d2b1f;font-size:1rem;}
    /* FORM */
    .form-card{background:white;border-radius:12px;padding:1.5rem;box-shadow:0 2px 10px rgba(0,0,0,.07);max-width:480px;}
    .form-group{margin-bottom:1rem;}
    .form-group label{display:block;font-size:.78rem;font-weight:600;color:#5c3d2e;margin-bottom:.4rem;text-transform:uppercase;}
    .form-group input,.form-group select{width:100%;padding:.6rem .9rem;border:1px solid #ddd;border-radius:8px;font-size:.9rem;}
    .form-group input:focus{outline:none;border-color:#5c3d2e;}
    .btn{padding:.65rem 1.5rem;border:none;border-radius:8px;cursor:pointer;font-weight:600;font-size:.88rem;background:#3d2b1f;color:#f5d08a;}
    .toast{position:fixed;bottom:1.5rem;left:50%;transform:translateX(-50%);background:#3d2b1f;color:#f5d08a;padding:.6rem 1.4rem;border-radius:20px;font-size:.85rem;opacity:0;transition:opacity .3s;pointer-events:none;}
    .toast.show{opacity:1;}
  </style>
</head>
<body>
<header>
  <div><h1>📚 Librería El Saber</h1><p>Bernal, Quilmes · 10.000+ títulos disponibles</p></div>
  <span style="background:rgba(245,208,138,.15);color:#f5d08a;padding:.4rem .9rem;border-radius:20px;font-size:.8rem;font-weight:600;">Sistema de Gestión</span>
</header>
<div class="search-bar">
  <input type="text" id="buscador" placeholder="🔍 Buscar libro, autor o ISBN…" oninput="buscar()">
  <select id="filtro-cat" onchange="buscar()">
    <option value="">Todas las categorías</option>
    <option value="novela">Novela</option>
    <option value="ciencia">Ciencia</option>
    <option value="historia">Historia</option>
    <option value="infantil">Infantil</option>
    <option value="tecnologia">Tecnología</option>
  </select>
</div>
<nav>
  <button class="active" onclick="tab('catalogo',this)">📖 Catálogo</button>
  <button onclick="tab('ventas',this)">💰 Últimas ventas</button>
  <button onclick="tab('ingreso',this)">➕ Ingresar libro</button>
</nav>
<div class="container">

  <!-- CATALOGO -->
  <div class="section active" id="s-catalogo">
    <p class="section-title">Catálogo de libros</p>
    <div class="libros-grid" id="grid-libros"></div>
  </div>

  <!-- VENTAS -->
  <div class="section" id="s-ventas">
    <p class="section-title">Últimas ventas</p>
    <div class="venta-row"><div class="venta-info"><h4>El Alquimista — Paulo Coelho</h4><p>19/04/2026 · 10:32 · Cliente: Laura M.</p></div><div class="venta-total">$7.200</div></div>
    <div class="venta-row"><div class="venta-info"><h4>Sapiens — Yuval Noah Harari</h4><p>19/04/2026 · 11:15 · Cliente: Marcos P.</p></div><div class="venta-total">$11.500</div></div>
    <div class="venta-row"><div class="venta-info"><h4>Harry Potter T1 + T2</h4><p>19/04/2026 · 12:00 · Cliente: Valentina R.</p></div><div class="venta-total">$18.400</div></div>
    <div class="venta-row"><div class="venta-info"><h4>Cien años de soledad</h4><p>18/04/2026 · 17:40 · Cliente: Roberto G.</p></div><div class="venta-total">$8.900</div></div>
    <div class="venta-row"><div class="venta-info"><h4>Python para todos</h4><p>18/04/2026 · 16:20 · Cliente: Diego F.</p></div><div class="venta-total">$13.200</div></div>
    <div class="venta-row"><div class="venta-info"><h4>El Principito (edición especial)</h4><p>18/04/2026 · 14:55 · Cliente: Ana L.</p></div><div class="venta-total">$5.800</div></div>
  </div>

  <!-- INGRESAR LIBRO -->
  <div class="section" id="s-ingreso">
    <p class="section-title">Ingresar nuevo libro</p>
    <div class="form-card">
      <div class="form-group"><label>Título</label><input type="text" placeholder="Título del libro"></div>
      <div class="form-group"><label>Autor</label><input type="text" placeholder="Nombre del autor"></div>
      <div class="form-group"><label>ISBN</label><input type="text" placeholder="978-XXXXXXXXX"></div>
      <div class="form-group"><label>Categoría</label><select><option>Novela</option><option>Ciencia</option><option>Historia</option><option>Infantil</option><option>Tecnología</option><option>Otro</option></select></div>
      <div class="form-group"><label>Precio ($)</label><input type="number" placeholder="0"></div>
      <div class="form-group"><label>Stock inicial</label><input type="number" placeholder="0"></div>
      <button class="btn" onclick="ingresar()">Guardar libro</button>
      <div id="msg-ingreso" style="margin-top:.8rem;font-size:.85rem;color:#2d6a4f;"></div>
    </div>
  </div>

</div>
<div class="toast" id="toast"></div>
<script>
const libros = [
  {id:1,titulo:"El Alquimista",autor:"Paulo Coelho",cat:"novela",precio:7200,emoji:"✨",stock:8},
  {id:2,titulo:"Sapiens",autor:"Yuval Noah Harari",cat:"historia",precio:11500,emoji:"🧠",stock:4},
  {id:3,titulo:"Harry Potter T1",autor:"J.K. Rowling",cat:"novela",precio:9200,emoji:"⚡",stock:12},
  {id:4,titulo:"Cien años de soledad",autor:"Gabriel García Márquez",cat:"novela",precio:8900,emoji:"🌀",stock:6},
  {id:5,titulo:"Python para todos",autor:"Charles Severance",cat:"tecnologia",precio:13200,emoji:"🐍",stock:3},
  {id:6,titulo:"El Principito",autor:"Antoine de Saint-Exupéry",cat:"infantil",precio:5800,emoji:"🌹",stock:15},
  {id:7,titulo:"Cosmos",autor:"Carl Sagan",cat:"ciencia",precio:9800,emoji:"🌌",stock:5},
  {id:8,titulo:"1984",autor:"George Orwell",cat:"novela",precio:7600,emoji:"👁",stock:9},
  {id:9,titulo:"Breve historia del tiempo",autor:"Stephen Hawking",cat:"ciencia",precio:8400,emoji:"🕳",stock:4},
  {id:10,titulo:"El código Da Vinci",autor:"Dan Brown",cat:"novela",precio:7100,emoji:"🗝",stock:7},
  {id:11,titulo:"JavaScript: The Good Parts",autor:"Douglas Crockford",cat:"tecnologia",precio:11800,emoji:"💛",stock:2},
  {id:12,titulo:"Donde viven los monstruos",autor:"Maurice Sendak",cat:"infantil",precio:4500,emoji:"👾",stock:10},
];
function tab(id,btn){
  document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('nav button').forEach(b=>b.classList.remove('active'));
  document.getElementById('s-'+id).classList.add('active');
  btn.classList.add('active');
}
function buscar(){
  const q=document.getElementById('buscador').value.toLowerCase();
  const cat=document.getElementById('filtro-cat').value;
  const filtrados=libros.filter(l=>
    (!q||l.titulo.toLowerCase().includes(q)||l.autor.toLowerCase().includes(q)) &&
    (!cat||l.cat===cat)
  );
  renderLibros(filtrados);
}
function renderLibros(lista){
  document.getElementById('grid-libros').innerHTML=lista.map(l=>`
    <div class="libro-card">
      <div class="libro-cover" style="background:#f5ebe0">${l.emoji}</div>
      <div class="libro-body">
        <div class="libro-title">${l.titulo}</div>
        <div class="libro-autor">${l.autor}</div>
        <span class="libro-cat">${l.cat}</span>
        <div class="libro-price">$${l.precio.toLocaleString('es-AR')}</div>
        <div class="libro-stock">Stock: ${l.stock} ejemplares</div>
        <button class="btn-comprar" onclick="comprar('${l.titulo}')">Comprar</button>
      </div>
    </div>`).join('');
}
function comprar(titulo){
  showToast('✔ '+titulo+' agregado al carrito');
}
function ingresar(){
  document.getElementById('msg-ingreso').textContent='✔ Libro registrado correctamente.';
  setTimeout(()=>document.getElementById('msg-ingreso').textContent='',3000);
}
function showToast(msg){
  const t=document.getElementById('toast');
  t.textContent=msg; t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'),2000);
}
renderLibros(libros);
</script>
</body>
</html>
