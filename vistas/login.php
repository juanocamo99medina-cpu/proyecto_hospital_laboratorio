<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — LabSys Premium</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Syne:wght@400;600;700;800&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --bg: #0a0f1a;
      --surface: #0f1724;
      --border: #1e2e4a;
      --accent: #00d4ff;
      --accent2: #00ff9d;
      --text: #e8f0fe;
      --text2: #7a9cc0;
      --font-display: 'Syne', sans-serif;
      --font-mono: 'Space Mono', monospace;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: var(--font-mono);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    /* BACKGROUND GRID */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(0, 212, 255, 0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0, 212, 255, 0.03) 1px, transparent 1px);
      background-size: 40px 40px;
      pointer-events: none;
      z-index: 0;
    }

    .scan-line {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--accent), transparent);
      animation: scan 4s linear infinite;
      pointer-events: none;
      z-index: 999;
      opacity: 0.3;
    }

    @keyframes scan {
      from {
        top: 0;
      }

      to {
        top: 100%;
      }
    }

    .login-card {
      background: var(--surface);
      border: 1px solid var(--border);
      padding: 48px;
      width: 100%;
      max-width: 420px;
      position: relative;
      z-index: 10;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    }

    .login-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--accent), var(--accent2));
    }

    .brand {
      font-family: var(--font-display);
      font-weight: 800;
      font-size: 2.2rem;
      color: var(--accent);
      text-align: center;
      margin-bottom: 8px;
      letter-spacing: -1px;
    }

    .brand span {
      color: var(--accent2);
    }

    .subtitle {
      text-align: center;
      font-size: 0.7rem;
      color: var(--text2);
      text-transform: uppercase;
      letter-spacing: 2px;
      margin-bottom: 40px;
      font-weight: 700;
    }

    .form-group {
      margin-bottom: 24px;
    }

    label {
      display: block;
      font-size: 0.65rem;
      color: var(--text2);
      text-transform: uppercase;
      letter-spacing: 1.5px;
      margin-bottom: 10px;
    }

    input {
      width: 100%;
      background: #060a13;
      border: 1px solid var(--border);
      color: var(--text);
      padding: 14px 16px;
      font-family: var(--font-mono);
      font-size: 0.9rem;
      outline: none;
      transition: all 0.2s;
    }

    input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 4px rgba(0, 212, 255, 0.1);
    }

    .btn-submit {
      width: 100%;
      padding: 16px;
      background: var(--accent);
      color: var(--bg);
      border: none;
      font-family: var(--font-mono);
      font-weight: 800;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      cursor: pointer;
      transition: all 0.3s;
      margin-top: 10px;
    }

    .btn-submit:hover {
      background: #33ddff;
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(0, 212, 255, 0.3);
    }

    .error-msg {
      background: rgba(255, 59, 92, 0.1);
      border: 1px solid rgba(255, 59, 92, 0.2);
      color: #ff3b5c;
      padding: 12px;
      font-size: 0.75rem;
      margin-bottom: 24px;
      text-align: center;
      font-family: var(--font-mono);
    }
  </style>
</head>

<body>

  <div class="scan-line"></div>

  <div class="login-card">
    <div class="brand">Lab<span>Sys</span></div>
    <div class="subtitle">// Acceso Administrativo</div>

    <?php
    if (isset($_GET['error']) && $_GET['error'] == 'credenciales') {
      echo '<div class="error-msg">ACCESO DENEGADO: CREDENCIALES INVÁLIDAS.</div>';
    }
    ?>

    <form action="../controladores/validacion_login.php" method="POST">
      <div class="form-group">
        <label>Identificador de Usuario</label>
        <input type="text" name="username" required placeholder="p. ej. admin_123">
      </div>

      <div class="form-group">
        <label>Código de Seguridad</label>
        <input type="password" name="password" required placeholder="••••••••">
      </div>

      <button type="submit" class="btn-submit">Sincronizar Acceso</button>
    </form>
  </div>

</body>

</html>