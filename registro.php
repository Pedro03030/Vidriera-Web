<<<<<<< HEAD
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agregar Usuario — VidreiraWeb</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --ink:     #0f0f0f;
      --paper:   #f5f2ec;
      --cream:   #faf8f3;
      --accent:  #c8a96e;
      --accent2: #2d6a4f;
      --muted:   #7a7065;
      --border:  rgba(15,15,15,.10);

      --ff-display: 'Playfair Display', Georgia, serif;
      --ff-body:    'DM Sans', sans-serif;

      --r-sm: 6px;
      --r-md: 12px;
      --r-lg: 20px;

      --shadow-card: 0 2px 16px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04);
      --shadow-hover: 0 12px 40px rgba(0,0,0,.13), 0 2px 8px rgba(0,0,0,.06);
      --transition: .28s cubic-bezier(.4,0,.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: var(--ff-body);
      font-weight: 300;
      background: var(--ink);
      color: var(--ink);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
      position: relative;
      overflow: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* Background decorativo igual al hero */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 70% 60% at 80% 50%, rgba(200,169,110,.12) 0%, transparent 70%),
        radial-gradient(ellipse 40% 50% at 10% 80%, rgba(45,106,79,.10) 0%, transparent 60%);
      pointer-events: none;
    }

    body::after {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(245,242,236,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(245,242,236,.03) 1px, transparent 1px);
      background-size: 60px 60px;
      pointer-events: none;
    }

    /* ── Card ── */
    .registro-card {
      background: #fff;
      border-radius: var(--r-lg);
      box-shadow: var(--shadow-hover);
      padding: 2.8rem 2.5rem;
      width: 100%;
      max-width: 560px;
      position: relative;
      z-index: 1;
      animation: fadeUp .55s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* Brand link arriba */
    .card-brand {
      display: block;
      font-family: var(--ff-display);
      font-size: 1rem;
      font-weight: 700;
      color: var(--muted);
      text-decoration: none;
      margin-bottom: 1.8rem;
      letter-spacing: .02em;
    }

    .card-brand span { color: var(--accent); }

    /* Eyebrow */
    .card-eyebrow {
      display: inline-block;
      font-size: .75rem;
      font-weight: 500;
      letter-spacing: .16em;
      text-transform: uppercase;
      color: var(--accent);
      border: 1px solid rgba(200,169,110,.3);
      border-radius: 100px;
      padding: .28rem .85rem;
      margin-bottom: 1rem;
    }

    .card-title {
      font-family: var(--ff-display);
      font-size: 2rem;
      font-weight: 900;
      line-height: 1.1;
      margin-bottom: .4rem;
    }

    .card-subtitle {
      font-size: .88rem;
      color: var(--muted);
      margin-bottom: 2rem;
    }

    /* Divider */
    .card-divider {
      width: 40px;
      height: 3px;
      background: var(--accent);
      border-radius: 2px;
      margin-bottom: 2rem;
    }

    /* Form fields */
    .form-label-custom {
      display: block;
      font-size: .75rem;
      font-weight: 500;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: .38rem;
    }

    .form-control-custom {
      width: 100%;
      background: var(--paper);
      border: 1px solid var(--border);
      border-radius: var(--r-sm);
      color: var(--ink);
      font-family: var(--ff-body);
      font-size: .9rem;
      padding: .7rem 1rem;
      transition: all var(--transition);
      margin-bottom: 1.2rem;
    }

    .form-control-custom::placeholder { color: rgba(15,15,15,.3); }

    .form-control-custom:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(200,169,110,.15);
      background: #fff;
    }

    /* Submit */
    .btn-submit {
      width: 100%;
      font-family: var(--ff-body);
      font-size: .88rem;
      font-weight: 500;
      letter-spacing: .08em;
      text-transform: uppercase;
      background: var(--ink);
      color: var(--paper);
      border: none;
      border-radius: var(--r-sm);
      padding: .88rem;
      cursor: pointer;
      transition: all var(--transition);
      margin-top: .4rem;
    }

    .btn-submit:hover {
      background: #222;
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(0,0,0,.2);
    }

    /* Feedback */
    .alert-custom {
      border-radius: var(--r-sm);
      padding: .7rem 1rem;
      font-size: .85rem;
      margin-top: 1rem;
    }

    .alert-custom.success {
      background: rgba(45,106,79,.08);
      border: 1px solid rgba(45,106,79,.2);
      color: var(--accent2);
    }

    .alert-custom.danger {
      background: rgba(185,28,28,.07);
      border: 1px solid rgba(185,28,28,.18);
      color: #b91c1c;
    }

    /* Login link */
    .login-link {
      text-align: center;
      margin-top: 1.4rem;
      font-size: .85rem;
      color: var(--muted);
    }

    .login-link a {
      color: var(--ink);
      font-weight: 500;
      text-decoration: none;
      border-bottom: 1px solid var(--accent);
      transition: color var(--transition);
    }

    .login-link a:hover { color: var(--accent); }
  </style>
</head>
<body>

  <div class="registro-card">

    <a href="index.php" class="card-brand">Vidriera<span>Web</span></a>

    <div class="card-eyebrow">✦ Nuevo usuario</div>
    <h1 class="card-title">Crear cuenta</h1>
    <p class="card-subtitle">Completá los datos para registrarte.</p>
    <div class="card-divider"></div>

    <div class="row g-0">
      <div class="col-12">
        <label class="form-label-custom">Nombre</label>
        <input type="text" id="nombre" name="nombre" class="form-control-custom" placeholder="Tu nombre completo" required>
      </div>
      <div class="col-12">
        <label class="form-label-custom">Email</label>
        <input type="email" id="email" name="email" class="form-control-custom" placeholder="tu@email.com" required>
      </div>
      <div class="col-12">
        <label class="form-label-custom">Contraseña</label>
        <input type="password" id="password_hash" name="password_hash" class="form-control-custom" placeholder="••••••••" required>
      </div>
      <div class="col-12">
        <label class="form-label-custom">Tipo de usuario</label>
        <select id="rol" name="rol" class="form-control-custom">
          <option value="alumno">Alumno</option>
          <option value="usuario">Usuario</option>
        </select>
      </div>
    </div>

    <button type="button" id="btn" class="btn-submit">Registrarse</button>

    <div id="datos"></div>

    <p class="login-link">¿Ya tenés cuenta? <a href="login.php">Ingresá acá</a></p>

  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $("#btn").click(function () {
      let nombre        = $("#nombre").val().trim();
      let email         = $("#email").val().trim();
      let password_hash = $("#password_hash").val().trim();
      let rol           = $("#rol").val().trim();

      if (!nombre)        { showAlert("El nombre no puede estar vacío.", "danger"); return; }
      if (!email)         { showAlert("El email no puede estar vacío.", "danger"); return; }
      if (!password_hash) { showAlert("La contraseña no puede estar vacía.", "danger"); return; }

      $.ajax({
        url: "back/insert.php",
        type: "POST",
        data: { nombre, email, password_hash, rol },
        success: function (resp) {
          var R = JSON.parse(resp);
          console.log(R);
          showAlert(R.mensaje, R.error ? "danger" : "success");
          if (!R.error) $("#nombre, #email, #password_hash").val(""); $("#rol").val("alumno");
        }
      });
    });

    function showAlert(msg, type) {
      $("#datos").html("<div class='alert-custom " + type + "'>" + msg + "</div>");
    }
  </script>
</body>
=======
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agregar Usuario — VidreiraWeb</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --ink:     #0f0f0f;
      --paper:   #f5f2ec;
      --cream:   #faf8f3;
      --accent:  #c8a96e;
      --accent2: #2d6a4f;
      --muted:   #7a7065;
      --border:  rgba(15,15,15,.10);

      --ff-display: 'Playfair Display', Georgia, serif;
      --ff-body:    'DM Sans', sans-serif;

      --r-sm: 6px;
      --r-md: 12px;
      --r-lg: 20px;

      --shadow-card: 0 2px 16px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04);
      --shadow-hover: 0 12px 40px rgba(0,0,0,.13), 0 2px 8px rgba(0,0,0,.06);
      --transition: .28s cubic-bezier(.4,0,.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: var(--ff-body);
      font-weight: 300;
      background: var(--ink);
      color: var(--ink);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
      position: relative;
      overflow: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* Background decorativo igual al hero */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 70% 60% at 80% 50%, rgba(200,169,110,.12) 0%, transparent 70%),
        radial-gradient(ellipse 40% 50% at 10% 80%, rgba(45,106,79,.10) 0%, transparent 60%);
      pointer-events: none;
    }

    body::after {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(245,242,236,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(245,242,236,.03) 1px, transparent 1px);
      background-size: 60px 60px;
      pointer-events: none;
    }

    /* ── Card ── */
    .registro-card {
      background: #fff;
      border-radius: var(--r-lg);
      box-shadow: var(--shadow-hover);
      padding: 2.8rem 2.5rem;
      width: 100%;
      max-width: 560px;
      position: relative;
      z-index: 1;
      animation: fadeUp .55s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* Brand link arriba */
    .card-brand {
      display: block;
      font-family: var(--ff-display);
      font-size: 1rem;
      font-weight: 700;
      color: var(--muted);
      text-decoration: none;
      margin-bottom: 1.8rem;
      letter-spacing: .02em;
    }

    .card-brand span { color: var(--accent); }

    /* Eyebrow */
    .card-eyebrow {
      display: inline-block;
      font-size: .75rem;
      font-weight: 500;
      letter-spacing: .16em;
      text-transform: uppercase;
      color: var(--accent);
      border: 1px solid rgba(200,169,110,.3);
      border-radius: 100px;
      padding: .28rem .85rem;
      margin-bottom: 1rem;
    }

    .card-title {
      font-family: var(--ff-display);
      font-size: 2rem;
      font-weight: 900;
      line-height: 1.1;
      margin-bottom: .4rem;
    }

    .card-subtitle {
      font-size: .88rem;
      color: var(--muted);
      margin-bottom: 2rem;
    }

    /* Divider */
    .card-divider {
      width: 40px;
      height: 3px;
      background: var(--accent);
      border-radius: 2px;
      margin-bottom: 2rem;
    }

    /* Form fields */
    .form-label-custom {
      display: block;
      font-size: .75rem;
      font-weight: 500;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: .38rem;
    }

    .form-control-custom {
      width: 100%;
      background: var(--paper);
      border: 1px solid var(--border);
      border-radius: var(--r-sm);
      color: var(--ink);
      font-family: var(--ff-body);
      font-size: .9rem;
      padding: .7rem 1rem;
      transition: all var(--transition);
      margin-bottom: 1.2rem;
    }

    .form-control-custom::placeholder { color: rgba(15,15,15,.3); }

    .form-control-custom:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(200,169,110,.15);
      background: #fff;
    }

    /* Submit */
    .btn-submit {
      width: 100%;
      font-family: var(--ff-body);
      font-size: .88rem;
      font-weight: 500;
      letter-spacing: .08em;
      text-transform: uppercase;
      background: var(--ink);
      color: var(--paper);
      border: none;
      border-radius: var(--r-sm);
      padding: .88rem;
      cursor: pointer;
      transition: all var(--transition);
      margin-top: .4rem;
    }

    .btn-submit:hover {
      background: #222;
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(0,0,0,.2);
    }

    /* Feedback */
    .alert-custom {
      border-radius: var(--r-sm);
      padding: .7rem 1rem;
      font-size: .85rem;
      margin-top: 1rem;
    }

    .alert-custom.success {
      background: rgba(45,106,79,.08);
      border: 1px solid rgba(45,106,79,.2);
      color: var(--accent2);
    }

    .alert-custom.danger {
      background: rgba(185,28,28,.07);
      border: 1px solid rgba(185,28,28,.18);
      color: #b91c1c;
    }

    /* Login link */
    .login-link {
      text-align: center;
      margin-top: 1.4rem;
      font-size: .85rem;
      color: var(--muted);
    }

    .login-link a {
      color: var(--ink);
      font-weight: 500;
      text-decoration: none;
      border-bottom: 1px solid var(--accent);
      transition: color var(--transition);
    }

    .login-link a:hover { color: var(--accent); }
  </style>
</head>
<body>

  <div class="registro-card">

    <a href="index.php" class="card-brand">Vidriera<span>Web</span></a>

    <div class="card-eyebrow">✦ Nuevo usuario</div>
    <h1 class="card-title">Crear cuenta</h1>
    <p class="card-subtitle">Completá los datos para registrarte.</p>
    <div class="card-divider"></div>

    <div class="row g-0">
      <div class="col-12">
        <label class="form-label-custom">Nombre</label>
        <input type="text" id="nombre" name="nombre" class="form-control-custom" placeholder="Tu nombre completo" required>
      </div>
      <div class="col-12">
        <label class="form-label-custom">Email</label>
        <input type="email" id="email" name="email" class="form-control-custom" placeholder="tu@email.com" required>
      </div>
      <div class="col-12">
        <label class="form-label-custom">Contraseña</label>
        <input type="password" id="password_hash" name="password_hash" class="form-control-custom" placeholder="••••••••" required>
      </div>
      <div class="col-12">
        <label class="form-label-custom">Tipo de usuario</label>
        <select id="rol" name="rol" class="form-control-custom">
          <option value="alumno">Alumno</option>
          <option value="usuario">Usuario</option>
        </select>
      </div>
    </div>

    <button type="button" id="btn" class="btn-submit">Registrarse</button>

    <div id="datos"></div>

    <p class="login-link">¿Ya tenés cuenta? <a href="login.php">Ingresá acá</a></p>

  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $("#btn").click(function () {
      let nombre        = $("#nombre").val().trim();
      let email         = $("#email").val().trim();
      let password_hash = $("#password_hash").val().trim();
      let rol           = $("#rol").val().trim();

      if (!nombre)        { showAlert("El nombre no puede estar vacío.", "danger"); return; }
      if (!email)         { showAlert("El email no puede estar vacío.", "danger"); return; }
      if (!password_hash) { showAlert("La contraseña no puede estar vacía.", "danger"); return; }

      $.ajax({
        url: "back/insert.php",
        type: "POST",
        data: { nombre, email, password_hash, rol },
        success: function (resp) {
          var R = JSON.parse(resp);
          console.log(R);
          showAlert(R.mensaje, R.error ? "danger" : "success");
          if (!R.error) $("#nombre, #email, #password_hash").val(""); $("#rol").val("alumno");
        }
      });
    });

    function showAlert(msg, type) {
      $("#datos").html("<div class='alert-custom " + type + "'>" + msg + "</div>");
    }
  </script>
</body>
>>>>>>> 7d118ae68e7e709aff82bd785532a4fb20050ee6
</html>