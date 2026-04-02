<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión — VidreiraWeb</title>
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

      --shadow-hover: 0 12px 40px rgba(0,0,0,.13), 0 2px 8px rgba(0,0,0,.06);
      --transition: .28s cubic-bezier(.4,0,.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: var(--ff-body);
      font-weight: 300;
      background: var(--ink);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
      position: relative;
      overflow: hidden;
      -webkit-font-smoothing: antialiased;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 70% 60% at 20% 50%, rgba(200,169,110,.12) 0%, transparent 70%),
        radial-gradient(ellipse 40% 50% at 90% 80%, rgba(45,106,79,.10) 0%, transparent 60%);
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
    .login-card {
      background: #fff;
      border-radius: var(--r-lg);
      box-shadow: var(--shadow-hover);
      padding: 2.8rem 2.5rem;
      width: 100%;
      max-width: 460px;
      position: relative;
      z-index: 1;
      animation: fadeUp .55s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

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
      color: var(--ink);
      margin-bottom: .4rem;
    }

    .card-subtitle {
      font-size: .88rem;
      color: var(--muted);
      margin-bottom: 2rem;
    }

    .card-divider {
      width: 40px;
      height: 3px;
      background: var(--accent);
      border-radius: 2px;
      margin-bottom: 2rem;
    }

    /* ── Form ── */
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

    /* Forgot password */
    .forgot-row {
      display: flex;
      justify-content: flex-end;
      margin-top: -.6rem;
      margin-bottom: 1.2rem;
    }

    .forgot-link {
      font-size: .8rem;
      color: var(--muted);
      text-decoration: none;
      border-bottom: 1px solid transparent;
      transition: all var(--transition);
    }

    .forgot-link:hover {
      color: var(--accent);
      border-color: var(--accent);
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
    }

    .btn-submit:hover {
      background: #222;
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(0,0,0,.2);
    }

    /* Divider OR */
    .or-divider {
      display: flex;
      align-items: center;
      gap: .8rem;
      margin: 1.4rem 0;
      color: var(--muted);
      font-size: .78rem;
      letter-spacing: .08em;
      text-transform: uppercase;
    }

    .or-divider::before,
    .or-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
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

    /* Register link */
    .register-link {
      text-align: center;
      margin-top: 1.4rem;
      font-size: .85rem;
      color: var(--muted);
    }

    .register-link a {
      color: var(--ink);
      font-weight: 500;
      text-decoration: none;
      border-bottom: 1px solid var(--accent);
      transition: color var(--transition);
    }

    .register-link a:hover { color: var(--accent); }
  </style>
</head>
<body>

  <div class="login-card">

    <a href="index.php" class="card-brand">Vidriera<span>Web</span></a>

    <div class="card-eyebrow">✦ Bienvenido de nuevo</div>
    <h1 class="card-title">Iniciar sesión</h1>
    <p class="card-subtitle">Ingresá tus datos para continuar.</p>
    <div class="card-divider"></div>

    <label class="form-label-custom">Email</label>
    <input type="email" id="email" name="email" class="form-control-custom" placeholder="tu@email.com" required>

    <label class="form-label-custom">Contraseña</label>
    <input type="password" id="password" name="password" class="form-control-custom" placeholder="••••••••" required>

    <div class="forgot-row">
      <a href="#" class="forgot-link">¿Olvidaste tu contraseña?</a>
    </div>

    <button type="button" id="btn" class="btn-submit">Ingresar</button>

    <div id="datos"></div>

    <div class="or-divider">o</div>

    <p class="register-link">¿No tenés cuenta? <a href="registro.php">Registrate acá</a></p>

  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $("#btn").click(function () {
      let email    = $("#email").val().trim();
      let password = $("#password").val().trim();

      if (!email)    { showAlert("El email no puede estar vacío.", "danger"); return; }
      if (!password) { showAlert("La contraseña no puede estar vacía.", "danger"); return; }

      $.ajax({
        url: "back/login.php",
        type: "POST",
        data: { email, password },
        success: function (resp) {
          var R = JSON.parse(resp);
          console.log(R);
          if (R.error) {
            showAlert(R.error, "danger");
          } else {
            showAlert(R.mensaje, "success");
            // Redirigir si el backend devuelve una URL
            if (R.redirect) setTimeout(() => window.location.href = R.redirect, 800);
          }
        }
      });
    });

    // Permitir enviar con Enter
    $(document).on("keypress", function(e) {
      if (e.which === 13) $("#btn").click();
    });

    function showAlert(msg, type) {
      $("#datos").html("<div class='alert-custom " + type + "'>" + msg + "</div>");
    }
  </script>
</body>
</html>