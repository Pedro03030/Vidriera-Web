<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kiosco Don Roberto</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; color: #1a1a2e; }
    header { background: linear-gradient(135deg, #e63946, #c1121f); color: white; padding: 1.2rem 2rem; display: flex; align-items: center; justify-content: space-between; }
    header h1 { font-size: 1.6rem; }
    header p { font-size: .85rem; opacity: .85; }
    .badge { background: #ffd60a; color: #1a1a2e; padding: .3rem .8rem; border-radius: 20px; font-weight: 700; font-size: .8rem; }
    nav { background: #1a1a2e; display: flex; gap: 0; }
    nav a { color: rgba(255,255,255,.7); text-decoration: none; padding: .8rem 1.4rem; font-size: .88rem; transition: all .2s; }
    nav a:hover, nav a.active { background: #e63946; color: white; }
    .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
    .section-title { font-size: 1.3rem; font-weight: 700; margin-bottom: 1.2rem; padding-bottom: .5rem; border-bottom: 3px solid #e63946; display: inline-block; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2.5rem; }
    .card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,.08); transition: transform .2s, box-shadow .2s; }
    .card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.13); }
    .card-img { background: #f8f9fa; height: 130px; display: flex; align-items: center; justify-content: center; font-size: 3rem; }
    .card-body { padding: .9rem; }
    .card-name { font-weight: 600; font-size: .95rem; margin-bottom: .25rem; }
    .card-cat { font-size: .75rem; color: #6c757d; margin-bottom: .5rem; }
    .card-price { font-size: 1.1rem; font-weight: 700; color: #e63946; }
    .card-stock { font-size: .75rem; color: #2d6a4f; margin-top: .3rem; }
    .btn-add { width: 100%; margin-top: .7rem; padding: .5rem; background: #e63946; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: .85rem; transition: background .2s; }
    .btn-add:hover { background: #c1121f; }
    .sidebar { position: fixed; right: 1.5rem; top: 50%; transform: translateY(-50%); background: white; border-radius: 16px; padding: 1.2rem; box-shadow: 0 4px 24px rgba(0,0,0,.12); width: 220px; }
    .sidebar h3 { font-size: 1rem; margin-bottom: .8rem; border-bottom: 2px solid #e63946; padding-bottom: .4rem; }
    .cart-item { display: flex; justify-content: space-between; font-size: .82rem; padding: .3rem 0; border-bottom: 1px solid #f0f0f0; }
    .cart-total { font-weight: 700; font-size: 1rem; margin-top: .7rem; color: #e63946; text-align: right; }
    .btn-pay { width: 100%; margin-top: .8rem; padding: .6rem; background: #2d6a4f; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
    .toast { position: fixed; bottom: 1.5rem; left: 50%; transform: translateX(-50%); background: #1a1a2e; color: white; padding: .6rem 1.4rem; border-radius: 20px; font-size: .85rem; opacity: 0; transition: opacity .3s; pointer-events: none; }
    .toast.show { opacity: 1; }
    @media(max-width:900px){ .sidebar{ position: static; transform: none; width: 100%; margin-top: 1.5rem; } }
  </style>
</head>
<body>

<header>
  <div>
    <h1>🏪 Kiosco Don Roberto</h1>
    <p>Av. San Martín 1234 · Abierto de 7:00 a 22:00</p>
  </div>
  <span class="badge">🛒 Sistema de Ventas</span>
</header>

<nav>
  <a href="#" class="active" onclick="filtrar('todos')">Todos</a>
  <a href="#" onclick="filtrar('golosinas')">Golosinas</a>
  <a href="#" onclick="filtrar('bebidas')">Bebidas</a>
  <a href="#" onclick="filtrar('snacks')">Snacks</a>
  <a href="#" onclick="filtrar('cigarrillos')">Cigarrillos</a>
</nav>

<div class="container">
  <div style="display:flex; gap:2rem; flex-wrap:wrap;">
    <div style="flex:1; min-width:300px;">
      <div id="productos"></div>
    </div>
    <div>
      <div class="sidebar">
        <h3>🛒 Carrito</h3>
        <div id="carrito-items"><p style="font-size:.8rem;color:#aaa;">Sin productos</p></div>
        <div class="cart-total" id="total">Total: $0</div>
        <button class="btn-pay" onclick="pagar()">Confirmar compra</button>
      </div>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
const productos = [
  { id:1, nombre:"Alfajor Havanna", cat:"golosinas", precio:850, emoji:"🍫", stock:24 },
  { id:2, nombre:"Coca-Cola 500ml", cat:"bebidas", precio:1200, emoji:"🥤", stock:18 },
  { id:3, nombre:"Papas Fritas Lay's", cat:"snacks", precio:950, emoji:"🥔", stock:30 },
  { id:4, nombre:"Chicles Beldent", cat:"golosinas", precio:350, emoji:"🍬", stock:50 },
  { id:5, nombre:"Agua Mineral 500ml", cat:"bebidas", precio:600, emoji:"💧", stock:40 },
  { id:6, nombre:"Maní Salado", cat:"snacks", precio:780, emoji:"🥜", stock:22 },
  { id:7, nombre:"Serpentina Rollo", cat:"golosinas", precio:200, emoji:"🍭", stock:60 },
  { id:8, nombre:"Fanta 500ml", cat:"bebidas", precio:1100, emoji:"🧃", stock:15 },
  { id:9, nombre:"Palitos Salados", cat:"snacks", precio:680, emoji:"🥨", stock:28 },
  { id:10, nombre:"Marlboro Rojo", cat:"cigarrillos", precio:2200, emoji:"🚬", stock:10 },
  { id:11, nombre:"Caramelos Sugus", cat:"golosinas", precio:150, emoji:"🍡", stock:80 },
  { id:12, nombre:"Sprite 500ml", cat:"bebidas", precio:1100, emoji:"🫧", stock:12 },
];

let carrito = {};
let categoriaActiva = 'todos';

function filtrar(cat) {
  categoriaActiva = cat;
  document.querySelectorAll('nav a').forEach(a => a.classList.remove('active'));
  event.target.classList.add('active');
  renderProductos();
}

function renderProductos() {
  const lista = categoriaActiva === 'todos' ? productos : productos.filter(p => p.cat === categoriaActiva);
  const cats = { golosinas:'Golosinas', bebidas:'Bebidas', snacks:'Snacks', cigarrillos:'Cigarrillos' };
  let html = '';
  if (categoriaActiva === 'todos') {
    Object.keys(cats).forEach(cat => {
      const items = productos.filter(p => p.cat === cat);
      html += `<p class="section-title">${cats[cat]}</p><div class="grid">`;
      items.forEach(p => html += cardHTML(p));
      html += '</div>';
    });
  } else {
    html += `<p class="section-title">${cats[categoriaActiva]||''}</p><div class="grid">`;
    lista.forEach(p => html += cardHTML(p));
    html += '</div>';
  }
  document.getElementById('productos').innerHTML = html;
}

function cardHTML(p) {
  return `<div class="card">
    <div class="card-img">${p.emoji}</div>
    <div class="card-body">
      <div class="card-name">${p.nombre}</div>
      <div class="card-cat">${p.cat}</div>
      <div class="card-price">$${p.precio.toLocaleString('es-AR')}</div>
      <div class="card-stock">Stock: ${p.stock} unidades</div>
      <button class="btn-add" onclick="agregar(${p.id})">+ Agregar</button>
    </div>
  </div>`;
}

function agregar(id) {
  const p = productos.find(x => x.id === id);
  carrito[id] = (carrito[id] || 0) + 1;
  renderCarrito();
  showToast(`✔ ${p.nombre} agregado`);
}

function renderCarrito() {
  const keys = Object.keys(carrito);
  if (!keys.length) {
    document.getElementById('carrito-items').innerHTML = '<p style="font-size:.8rem;color:#aaa;">Sin productos</p>';
    document.getElementById('total').textContent = 'Total: $0';
    return;
  }
  let total = 0;
  let html = '';
  keys.forEach(id => {
    const p = productos.find(x => x.id == id);
    const subtotal = p.precio * carrito[id];
    total += subtotal;
    html += `<div class="cart-item"><span>${p.nombre} x${carrito[id]}</span><span>$${subtotal.toLocaleString('es-AR')}</span></div>`;
  });
  document.getElementById('carrito-items').innerHTML = html;
  document.getElementById('total').textContent = `Total: $${total.toLocaleString('es-AR')}`;
}

function pagar() {
  if (!Object.keys(carrito).length) { showToast('⚠ El carrito está vacío'); return; }
  carrito = {};
  renderCarrito();
  showToast('✔ ¡Compra confirmada! Gracias.');
}

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2000);
}

renderProductos();
</script>
</body>
</html>
