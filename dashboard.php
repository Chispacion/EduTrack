<?php
session_start();
if (empty($_SESSION['usuario'])){
  header('Location: login.php');
  exit;
}
$usuario = $_SESSION['usuario'];

$studentsFile = __DIR__ . '/students.json';
function load_students($path){
  if (!file_exists($path)) return [];
  $j = file_get_contents($path);
  $arr = json_decode($j, true);
  return is_array($arr) ? $arr : [];
}
function save_students($path, $data){
  file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

$all = load_students($studentsFile);
// ensure structure per user
if (!isset($all[$usuario])) $all[$usuario] = [
  ['nombre'=>'Juan Pérez','asignatura'=>'Matemáticas','nota'=>'4.5'],
  ['nombre'=>'Laura Gómez','asignatura'=>'Ciencias','nota'=>'3.8'],
  ['nombre'=>'Carlos Ruiz','asignatura'=>'Historia','nota'=>'4.2']
];

// Handle POST add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nombre'])){
  $n = trim($_POST['nombre']);
  $a = trim($_POST['asignatura']);
  $no = trim($_POST['nota']);
  if ($n !== '' && $a !== '' && $no !== ''){
    array_unshift($all[$usuario], ['nombre'=>$n,'asignatura'=>$a,'nota'=>$no]);
    save_students($studentsFile, $all);
    header('Location: dashboard.php');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EduTrack - Dashboard</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1 class="brand">EduTrack</h1>
      <nav class="main-nav">
        <a href="index.php">Inicio</a>
        <a href="logout.php" class="btn">Cerrar sesión</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="welcome">
      <h2>Hola, <?php echo htmlspecialchars($usuario); ?> 👋</h2>
      <p class="muted">Panel de control - Lista de estudiantes</p>
    </section>

    <section class="controls">
      <div class="search">
        <input id="searchInput" type="search" placeholder="Buscar por nombre o asignatura...">
      </div>
      <button id="toggleAdd" class="btn">Añadir estudiante</button>
    </section>

    <section id="addForm" class="card hidden">
      <h3>Agregar estudiante</h3>
      <form id="studentForm" action="dashboard.php" method="post">
        <label>Nombre</label>
        <input type="text" name="nombre" required>
        <label>Asignatura</label>
        <input type="text" name="asignatura" required>
        <label>Nota</label>
        <input type="number" step="0.1" min="0" max="5" name="nota" required>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </form>
    </section>

    <section class="table-wrap card">
      <h3>Lista de estudiantes</h3>
      <table id="studentsTable" class="styled-table">
        <thead>
          <tr><th>Nombre</th><th>Asignatura</th><th>Nota</th></tr>
        </thead>
        <tbody>
        <?php foreach ($all[$usuario] as $s): ?>
          <tr>
            <td><?php echo htmlspecialchars($s['nombre']); ?></td>
            <td><?php echo htmlspecialchars($s['asignatura']); ?></td>
            <td><?php echo htmlspecialchars($s['nota']); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>

  <script src="assets/js/scripts.js"></script>
</body>
</html>
