<?php
include("conexion.php");

if (isset($_GET['eliminar'])) {
  $id = $_GET['eliminar'];
  $sql = "DELETE FROM docentes WHERE id_docente = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $id);
  $stmt->execute();
  echo "<script>alert('Docente eliminado correctamente'); window.location='docentes_listar.php';</script>";
}

// OBTENER lista
$result = $conn->query("SELECT * FROM docentes");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Docentes</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="docentes_insertar.php">Insertar Docente</a>
    </nav>
  </header>

  <main class="contenido">
    <h2> Lista de Docentes</h2>

    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Materia</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Acciones</th>
      </tr>

      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id_docente'] ?></td>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['edad'] ?></td>
        <td><?= $row['materia'] ?></td>
        <td><?= $row['correo'] ?></td>
        <td><?= $row['telefono'] ?></td>
        <td>
          <a href="docentes_editar.php?id=<?= $row['id_docente'] ?>" class="btn btn-edit">Editar</a>
          <a href="docentes_listar.php?eliminar=<?= $row['id_docente'] ?>" class="btn btn-delete" onclick="return confirm('¿Eliminar este docente?');">Eliminar</a>
        </td>
      </tr>
      <?php } ?>
    </table>

    <br>
    <a href="docentes_insertar.php" class="btn btn-insert"> Ingresa Un Nuevo Docente</a>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>
