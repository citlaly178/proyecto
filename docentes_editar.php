<?php
include("conexion.php");

if (!isset($_GET['id'])) {
  header("Location: docentes_listar.php");
  exit;
}

$id_docente = $_GET['id'];

// Obtener datos
$sql = "SELECT * FROM docentes WHERE id_docente = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_docente);
$stmt->execute();
$result = $stmt->get_result();
$docente = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre = $_POST['nombre'];
  $edad = $_POST['edad'];
  $materia = $_POST['materia'];
  $correo = $_POST['correo'];
  $telefono = $_POST['telefono'];

  $update = "UPDATE docentes SET nombre=?, edad=?, materia=?, correo=?, telefono=? WHERE id_docente=?";
  $stmt2 = $conn->prepare($update);
  $stmt2->bind_param("sissss", $nombre, $edad, $materia, $correo, $telefono, $id_docente);
  if ($stmt2->execute()) {
    echo "<script>alert('Docente actualizado correctamente'); window.location='docentes_listar.php';</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Docente</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
  <header class="header">
    <div class="logo">Sistema Escolar</div>
    <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="docentes_listar.php">Docentes</a>
    </nav>
  </header>

  <main class="contenido">
    <h2>Editar Docente</h2>

    <form method="post" class="formulario">
      <label>Nombre completo:</label>
      <input type="text" name="nombre" value="<?= $docente['nombre'] ?>" required>

      <label>Edad:</label>
      <input type="number" name="edad" value="<?= $docente['edad'] ?>" required>

      <label>Materia:</label>
      <input type="text" name="materia" value="<?= $docente['materia'] ?>" required>

      <label>Correo:</label>
      <input type="email" name="correo" value="<?= $docente['correo'] ?>" required>

      <label>Teléfono:</label>
      <input type="text" name="telefono" value="<?= $docente['telefono'] ?>" required>

      <input type="submit" value="Guardar cambios" class="btn btn-edit">
      <a href="docentes_listar.php" class="btn btn-list">Cancelar</a>
    </form>
  </main>

  <footer class="footer">
    <p>© 2025 Sistema Escolar — Módulo Docentes</p>
  </footer>
</body>
</html>
