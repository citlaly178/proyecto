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
      background-color: #a674f7;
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
</head>
<body>
  <h2>Listado de Materias</h2>
  <a href="materias_insertar.php">Insertar nueva materia</a>
  <br><br>

  <table>
    <tr>
      <th>ID Materia</th>
      <th>Nombre</th>
      <th>Descripción</th>
      <th>Horas por día</th>
      <th>Acciones</th>
    </tr>

    <?php
    $resultado = $conexion->query("SELECT * FROM materias");
    while ($fila = $resultado->fetch_assoc()) {
      echo "<tr>
        <td>{$fila['id_materia']}</td>
        <td>{$fila['nombre_materia']}</td>
        <td>{$fila['descripcion']}</td>
        <td>{$fila['horas_dia']}</td>
        <td>
          <a href='materias_editar.php?id={$fila['id_materia']}'>Editar</a> |
          <a href='materias_eliminar.php?id={$fila['id_materia']}'>Eliminar</a>
        </td>
      </tr>";
    }
    ?>
  </table>
</body>
</html>
