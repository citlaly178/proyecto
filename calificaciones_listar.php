<?php
include("conexion.php");

//eliminar
if (isset($_GET['eliminar'])) {
  $id = $_GET['eliminar'];
  $sql = "DELETE FROM calificaciones WHERE id_calificacion = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $id);
  $stmt->execute();
  echo "<script>alert('Calificación eliminada'); window.location='calificaciones_listar.php';</script>";
}

// lista
$result = $conn->query("SELECT * FROM calificaciones ORDER BY id_calificacion DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Calificaciones</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="calificaciones_insertar.php">Insertar Calificación</a>
    </nav>
  </header>

  <main class="contenido">
    <h2>📘 Calificaciones </h2>

    <table>
      <tr>
        <th>ID</th>
        <th>ID Alumno</th>
        <th>Nombre Alumno</th>
        <th>Materia</th>
        <th>Docente</th>
        <th>Calificación</th>
        <th>Periodo</th>
        <th>Acciones</th>
      </tr>

      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id_calificacion'] ?></td>
        <td><?= $row['id_alumno'] ?></td>
        <td><?= $row['nombre_alumno'] ?></td>
        <td><?= $row['materia'] ?></td>
        <td><?= $row['nombre_docente'] ?></td>
        <td><?= $row['calificacion'] ?></td>
        <td><?= $row['periodo'] ?></td>
        <td>
          <a href="calificaciones_editar.php?id=<?= $row['id_calificacion'] ?>" class="btn btn-edit">Editar</a>
          <a href="calificaciones_listar.php?eliminar=<?= $row['id_calificacion'] ?>" class="btn btn-delete" onclick="return confirm('¿Eliminar esta calificación?');">Eliminar</a>
        </td>
      </tr>
      <?php } ?>
    </table>

    <br>
    <a href="calificaciones_insertar.php" class="btn btn-insert"> Nueva Calificación</a>
  </main>

  <footer class="footer">
  
  </footer>
</body>
</html>
