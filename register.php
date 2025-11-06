<?php
session_start();

$usersFile = __DIR__ . '/users.json';

function load_users($path){
  if (!file_exists($path)) return [];
  $json = file_get_contents($path);
  $arr = json_decode($json, true);
  return is_array($arr) ? $arr : [];
}

function save_users($path, $users){
  file_put_contents($path, json_encode(array_values($users), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  $user = trim($_POST['usuario'] ?? '');
  $pass = $_POST['password'] ?? '';
  $pass2 = $_POST['password2'] ?? '';

  if ($user === '' || $pass === '' || $pass2 === ''){
    $error = 'Completa todos los campos.';
  } elseif ($pass !== $pass2){
    $error = 'Las contraseñas no coinciden.';
  } elseif (strlen($pass) < 6){
    $error = 'La contraseña debe tener al menos 6 caracteres.';
  } else {
    $users = load_users($usersFile);
    foreach ($users as $u){
      if (isset($u['usuario']) && $u['usuario'] === $user){
        $error = 'El usuario ya existe.';
        break;
      }
    }
    if ($error === ''){
      $users[] = ['usuario' => $user, 'password_hash' => password_hash($pass, PASSWORD_DEFAULT)];
      save_users($usersFile, $users);
      $_SESSION['usuario'] = $user;
      header('Location: dashboard.php');
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EduTrack - Registro</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main style="max-width:480px;margin:40px auto;padding:0 16px">
    <div class="card">
      <h2>Crear cuenta de profesor</h2>
      <?php if ($error): ?>
        <p style="color:#b91c1c"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>
      <form action="register.php" method="post">
        <label>Usuario</label>
        <input type="text" name="usuario" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <label>Confirmar contraseña</label>
        <input type="password" name="password2" required>

        <button type="submit" class="btn">Crear cuenta</button>
      </form>
      <p class="muted" style="margin-top:12px">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
  </main>
</body>
</html>
