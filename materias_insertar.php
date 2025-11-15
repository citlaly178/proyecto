<?php include("conexion_m.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Insertar Materia</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #3877c9ff;
      padding: 40px;
      text-align: center;
    }
    form {
      background-color: #0d4a83ff;
      padding: 20px 30px;
      border-radius: 10px;
      display: inline-block;
    }
    input, textarea {
      padding: 8px;
      width: 220px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    input[type="submit"] {
      background-color: #4CAF50;
      color: white;
      border: none;
      cursor: pointer;
      padding: 10px 20px;
      margin-top: 10px;
    }
    input[type="submit"]:hover {
      background-color: #45a049;
    }
    a {
      color: #007BFF;
      text-decoration: none;
      margin-left: 10px;
    }
  </style>
</head>
<body>
  <h2>Insertar Materia</h2>

  <form method="post">
    <table>
      <tr>
        <td><label for="id_materia">ID Materia:</label></td>
        <td><input type="text" name="id_materia" id="id_materia" required></td>
      </tr>
      <tr>
        <td><label for="nombre_materia">Nombre:</label></td>
        <td><input type="text" name="nombre_materia" id="nombre_materia" required></td>
      </tr>
      <tr>
        <td><label for="descripcion">Descripción:</label></td>
        <td><textarea name="descripcion" id="descripcion" required></textarea></td>
      </tr>
      <tr>
        <td><label for="horas_dia">Horas por día:</label></td>
        <td><input type="number" name="horas_dia" id="horas_dia" required></td>
      </tr>
      <tr>
        <td colspan="2" style="text-align:center;">
          <input type="submit" name="guardar" value="Guardar">
          <a href="materias_listar.php">Ver Materias</a>
        </td>
      </tr>
    </table>
  </form>

  <?php
  if (isset($_POST['guardar'])) {
    $id = $_POST['id_materia'];
    $nombre = $_POST['nombre_materia'];
    $descripcion = $_POST['descripcion'];
    $horas = $_POST['horas_dia'];

    $sql = $conexion->prepare("INSERT INTO materias (id_materia, nombre_materia, descripcion, horas_dia) VALUES (?, ?, ?, ?)");
    $sql->bind_param("sssi", $id, $nombre, $descripcion, $horas);

    if ($sql->execute()) {
      echo "<p style='color:green;'>Materia registrada correctamente.</p>";
    } else {
      echo "<p style='color:red;'>Error: " . $conexion->error . "</p>";
    }
  }
  ?>
  <a href="index.php" class="btn btn-list">Regresar</a>
</body>
</html>
