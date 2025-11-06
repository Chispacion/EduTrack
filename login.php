<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
$error = '';
$users = []; // Initialize empty array by default

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $_POST['usuario'] ?? '';
  $pass = $_POST['password'] ?? '';
  $users = load_users(USERS_FILE);
  
  $found = false;
  foreach ($users as $u) {
    if (isset($u['usuario']) && $u['usuario'] === $user){
      $found = true;
      if (isset($u['password_hash']) && password_verify($pass, $u['password_hash'])){
        $_SESSION['usuario'] = $user;
        header('Location: dashboard.php');
        exit;
      } else {
        $error = 'Usuario o contraseña inválidos';
      }
      break;
    }
  }
  if (!$found) $error = 'Usuario o contraseña inválidos';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EduTrack - Login</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .btn-fixed {
      position: fixed;
      top: 16px;
      right: 16px;
      background: #3498db;
      color: white;
      padding: 8px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 14px;
    }
    .btn-fixed:hover {
      background: #2980b9;
    }
  </style>
</head>
<body>

  <!-- Botón fijo fuera del main -->
  <a href="index.php" class="btn-fixed">Volver al inicio</a>

  <main style="max-width:420px;margin:80px auto;padding:0 16px;">
    <div class="card">
      <h2>Iniciar sesión</h2>
      <?php if (!empty($error)): ?>
        <p style="color:#b91c1c"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>
      <form action="login.php" method="post">
        <label>Usuario:</label>
        <input type="text" name="usuario" required>
        <label>Contraseña:</label>
        <input type="password" name="password" required>
        <div style="display:flex;gap:10px;align-items:center;margin-top:12px">
          <button type="submit" class="btn">Entrar</button>
        </div>
      </form>
      <p class="muted" style="margin-top:12px">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
    </div>
  </main>

</body>
</html>
