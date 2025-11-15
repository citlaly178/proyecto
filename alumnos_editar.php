<?php
// alumnos_editar.php
require 'conexion.php';

if (!isset($_GET['id'])) {
    header("Location: alumnos_listar.php");
    exit;
}
$id = $_GET['id'];

// si viene POST, actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $edad = $_POST['edad'] !== '' ? (int)$_POST['edad'] : null;
    $fecha = $_POST['fecha_nacimiento'] !== '' ? $_POST['fecha_nacimiento'] : null;

    $stmt = $conn->prepare("UPDATE alumnos SET nombre=?, apellidos=?, edad=?, fecha_nacimiento=? WHERE id_alumno=?");
    if (!$stmt) die("Error prepare: " . $conn->error);

    // manejar NULL para edad
    if ($edad === null) {
        $edad_param = null;
        $stmt->bind_param("ssiss", $nombre, $apellidos, $edad_param, $fecha, $id);
    } else {
        $stmt->bind_param("ssiss", $nombre, $apellidos, $edad, $fecha, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Alumno actualizado'); window.location='alumnos_listar.php';</script>";
        exit;
    } else {
        $err = $conn->error;
        echo "<script>alert('Error: " . addslashes($err) . "'); window.history.back();</script>";
        exit;
    }
}

// si no POST, obtener datos para mostrar en el form
$stmt = $conn->prepare("SELECT * FROM alumnos WHERE id_alumno = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$res = $stmt->get_result();
$alumno = $res->fetch_assoc();
if (!$alumno) {
    echo "<script>alert('Alumno no encontrado'); window.location='alumnos_listar.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar Alumno</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <div class="header"><h1>Editar Alumno</h1></div>
  <div class="container">
    <nav>
      <a href="index.php">Inicio</a>
      <a href="alumnos_insertar.php">Insertar Alumno</a>
      <a href="alumnos_listar.php" class="active">Listar Alumnos</a>
    </nav>

    <form method="post">
      <div class="form-row">
        <div style="flex:1;">
          <label>ID Alumno (no editable)</label>
          <input type="text" value="<?= htmlspecialchars($alumno['id_alumno']) ?>" disabled>
        </div>
        <div style="flex:1;">
          <label for="nombre">Nombre</label>
          <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($alumno['nombre']) ?>" required>
        </div>
        <div style="flex:1;">
          <label for="apellidos">Apellidos</label>
          <input type="text" name="apellidos" id="apellidos" value="<?= htmlspecialchars($alumno['apellidos']) ?>" required>
        </div>
      </div>

      <div class="form-row" style="margin-top:12px;">
        <div style="flex:0 0 120px;">
          <label for="edad">Edad</label>
          <input type="number" name="edad" id="edad" value="<?= $alumno['edad'] !== null ? htmlspecialchars($alumno['edad']) : '' ?>">
        </div>
        <div style="flex:1;">
          <label for="fecha_nacimiento">Fecha de nacimiento</label>
          <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" value="<?= $alumno['fecha_nacimiento'] !== null ? htmlspecialchars($alumno['fecha_nacimiento']) : '' ?>">
        </div>
      </div>

      <div style="margin-top:12px;">
        <input type="submit" class="btn-primary" value="Actualizar">
        <a href="alumnos_listar.php" style="margin-left:8px;">Cancelar</a>
      </div>
    </form>
  </div>
</body>
</html>
