<?php
include("conexion.php");

if (!isset($_GET['id'])) {
  header("Location: calificaciones_listar.php");
  exit;
}

$id_calificacion = $_GET['id'];

//  datos
$sql = "SELECT * FROM calificaciones WHERE id_calificacion = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_calificacion);
$stmt->execute();
$result = $stmt->get_result();
$cal = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_alumno = $_POST['id_alumno'];
  $nombre_alumno = $_POST['nombre_alumno'];
  $materia = $_POST['materia'];
  $nombre_docente = $_POST['nombre_docente'];
  $calificacion = $_POST['calificacion'];
  $periodo = $_POST['periodo'];

  $update = "UPDATE calificaciones SET id_alumno=?, nombre_alumno=?, materia=?, nombre_docente=?, calificacion=?, periodo=? WHERE id_calificacion=?";
  $stmt2 = $conn->prepare($update);
  $stmt2->bind_param("ssssssi", $id_alumno, $nombre_alumno, $materia, $nombre_docente, $calificacion, $periodo, $id_calificacion);
  if ($stmt2->execute()) {
    echo "<script>alert('✅ Tu calificacion fue actualizada'); window.location='calificaciones_listar.php';</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Calificación</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="calificaciones_listar.php">Calificaciones</a>
    </nav>
  </header>

  <main class="contenido">
    <h2> Vamos a Editar tu Calificación</h2>

    <form method="post" class="formulario">
      <label>ID Alumno:</label>
      <input type="text" name="id_alumno" value="<?= $cal['id_alumno'] ?>" required>

      <label>Nombre del Alumno:</label>
      <input type="text" name="nombre_alumno" value="<?= $cal['nombre_alumno'] ?>" required>

      <label>Materia:</label>
      <input type="text" name="materia" value="<?= $cal['materia'] ?>" required>

      <label>Nombre del Docente:</label>
      <input type="text" name="nombre_docente" value="<?= $cal['nombre_docente'] ?>" required>

      <label>Calificación:</label>
      <input type="number" step="0.01" min="0" max="10" name="calificacion" value="<?= $cal['calificacion'] ?>" required>

      <label>Periodo:</label>
      <input type="text" name="periodo" value="<?= $cal['periodo'] ?>" required>

      <input type="submit" value="Guardar cambios" class="btn btn-edit">
      <a href="calificaciones_listar.php" class="btn btn-list">Cancelar</a>
    </form>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>
