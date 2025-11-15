<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_alumno = $_POST['id_alumno'];
  $nombre_alumno = $_POST['nombre_alumno'];
  $materia = $_POST['materia'];
  $nombre_docente = $_POST['nombre_docente'];
  $calificacion = $_POST['calificacion'];
  $periodo = $_POST['periodo'];

  $sql = "INSERT INTO calificaciones (id_alumno, nombre_alumno, materia, nombre_docente, calificacion, periodo)
          VALUES (?, ?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ssssds", $id_alumno, $nombre_alumno, $materia, $nombre_docente, $calificacion, $periodo);

  if ($stmt->execute()) {
    echo "<script>alert('✅ tu calificasion a sidio guardada correctamente'); window.location='calificaciones_listar.php';</script>";
  } else {
    echo "<script>alert('❌ Error al  la calificación: " . $stmt->error . "');</script>";
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Insertar Calificación</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="alumnos_listar.php">Alumnos</a>
      <a href="docentes_listar.php">Docentes</a>
      <a href="calificaciones_listar.php" class="active">Calificaciones</a>
    </nav>
  </header>

  <main class="contenido">
    <h2>🧾 Insertar Calificación</h2>

    <form method="post" class="formulario">
      <label>ID del Alumno:</label>
      <input type="text" name="id_alumno" required>

      <label>Nombre del Alumno:</label>
      <input type="text" name="nombre_alumno" required>

      <label>Materia:</label>
      <input type="text" name="materia" required>

      <label>Nombre del Docente:</label>
      <input type="text" name="nombre_docente" required>

      <label>Calificación:</label>
      <input type="number" name="calificacion" step="0.01" min="0" max="10" required>

      <label>Periodo:</label>
      <input type="text" name="periodo" required>

      <input type="submit" value="Guardar" class="btn btn-insert">
      <a href="calificaciones_listar.php" class="btn btn-list">Ver Calificaciones</a>
    </form>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>
<?php include("conexion_m.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado de Materias</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #6a91e3ff;
      padding: 30px;
      text-align: center;
    }
    table {
      width: 80%;
      margin: auto;
      border-collapse: collapse;
      background-color: #fff;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: center;
    }
    th {
      background-color: #df56adff;
      color: white;
    }
    a {
      color: #007BFF;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>