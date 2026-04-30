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
      --r-lg: 20px;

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
      flex-direction: column;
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

    /* ── Campos ── */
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

    .form-control-custom.is-invalid {
      border-color: #b91c1c;
      box-shadow: 0 0 0 3px rgba(185,28,28,.1);
    }

    /* ── Botón ── */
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

    .btn-submit:active { transform: translateY(0); }

    /* ── Feedback ── */
    .alert-custom {
      border-radius: var(--r-sm);
      padding: .7rem 1rem;
      font-size: .85rem;
      margin-top: 1rem;
      display: flex;
      align-items: center;
      gap: .5rem;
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

    /* ── Link registro ── */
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

  <!-- Logos destacados FUERA de la card -->
  <div style="
    display:flex;
    align-items:center;
    justify-content:center;
    gap:32px;
    margin-bottom:28px;
    padding: 18px 32px;
    background: rgba(255,255,255,0.07);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.12);
    width: 100%;
    max-width: 460px;
  ">
    <img src="assets/logos/logo_tecnica.png" alt="EST"
         style="height:90px;width:auto;object-fit:contain;filter:brightness(0) invert(1);drop-shadow(0 2px 8px rgba(0,0,0,0.4));">
    <div style="width:1px;height:70px;background:rgba(255,255,255,0.2);"></div>
    <img src="assets/logos/logo_prog.png" alt="Prog"
         style="height:90px;width:auto;object-fit:contain;filter:drop-shadow(0 2px 8px rgba(0,0,0,0.4));">
  </div>

  <div class="login-card">

    <a href="index.php" class="card-brand">Vidriera<span>Web</span></a>

    <div class="card-eyebrow">✦ Bienvenido</div>
    <h1 class="card-title">Iniciar sesión</h1>
    <p class="card-subtitle">Ingresá tus datos para continuar.</p>
    <div class="card-divider"></div>

    <label class="form-label-custom">Email</label>
    <input type="email" id="email" class="form-control-custom" placeholder="tu@email.com">

    <label class="form-label-custom">Contraseña</label>
    <input type="password" id="password_hash" class="form-control-custom" placeholder="••••••••">

    <button type="button" id="btnLogin" class="btn-submit">Ingresar</button>

    <div id="datos"></div>

    <p class="register-link">¿No tenés cuenta? <a href="registro.php">Registrate acá</a></p>

  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function showAlert(msg, type) {
      let icon = type === "success" ? "✔" : "✖";
      $("#datos").html("<div class='alert-custom " + type + "'>" + icon + " " + msg + "</div>");
    }

    $(".form-control-custom").on("input", function () {
      $(this).removeClass("is-invalid");
      $("#datos").html("");
    });

    // También enviar con Enter
    $(".form-control-custom").on("keydown", function (e) {
      if (e.key === "Enter") $("#btnLogin").click();
    });

    $("#btnLogin").click(function () {
      let email         = $("#email").val().trim();
      let password_hash = $("#password_hash").val().trim();

      let valid = true;

      if (!email) {
        $("#email").addClass("is-invalid");
        valid = false;
      }
      if (!password_hash) {
        $("#password_hash").addClass("is-invalid");
        valid = false;
      }
      if (!valid) {
        showAlert("Completá todos los campos.", "danger");
        return;
      }

      // Capturar redirect si viene en URL
const urlParams = new URLSearchParams(window.location.search);
const redirectUrl = urlParams.get('redirect') || '';

$.ajax({
        url: "back/login.php",
        type: "POST",
        data: { email, password_hash, redirect: redirectUrl },
        success: function (resp) {
          var R = JSON.parse(resp);
          console.log(R);
          if (R.error) {
            showAlert(R.error, "danger");
          } else {
            showAlert(R.mensaje, "success");
            // Redirigir luego de 1 segundo
            setTimeout(function () {
              window.location.href = R.redirigir || "principal.php";
            }, 1000);
          }
        },
        error: function () {
          showAlert("Error al conectar con el servidor.", "danger");
        }
      });
    });
  </script>
</body>
</html>