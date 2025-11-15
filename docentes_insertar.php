<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_docente = $_POST['id_docente'];
  $nombre = $_POST['nombre'];
  $edad = $_POST['edad'];
  $materia = $_POST['materia'];
  $correo = $_POST['correo'];
  $telefono = $_POST['telefono'];

  $sql = "INSERT INTO docentes (id_docente, nombre, edad, materia, correo, telefono)
          VALUES (?, ?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ssisss", $id_docente, $nombre, $edad, $materia, $correo, $telefono);

  if ($stmt->execute()) {
    echo "<script>alert('Docente insertado correctamente'); window.location='docentes_listar.php';</script>";
  } else {
    echo "<script>alert('Error al insertar: " . $stmt->error . "');</script>";
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Insertar Docente</title>
  <link rel="stylesheet" href="estilo_docentes.css">
</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="alumnos_listar.php">Alumnos</a>
      <a href="docentes_listar.php">Docentes</a>
    </nav>
  </header>

  <main class="contenido">
    <h2> Insertar nuevo docente</h2>

    <form action="docentes_insertar.php" method="post" class="formulario">
      <label>ID Docente:</label>
      <input type="text" name="id_docente" required>

      <label>Nombre completo:</label>
      <input type="text" name="nombre" required>

      <label>Edad:</label>
      <input type="number" name="edad" required>

      <label>Materia que imparte:</label>
      <input type="text" name="materia" required>

      <label>Correo electrónico:</label>
      <input type="email" name="correo" required>

      <label>Teléfono:</label>
      <input type="text" name="telefono" required>

      <input type="submit" value="Guardar" class="btn btn-insert">
      <a href="docentes_listar.php" class="btn btn-list">Ver a los docentes</a>
    </form>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>
