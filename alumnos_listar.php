<?php include("conexion_m.php"); ?>
<?php
require 'conexion.php';

$res = $conn->query("SELECT * FROM alumnos ORDER BY nombre, apellidos");
$alumnos = [];
if ($res) {
    while ($row = $res->fetch_assoc()) $alumnos[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Lista de Alumnos</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <div class="header"><h1>Lista de Alumnos</h1></div>
  <div class="container">
    <nav>
      <a href="index.php">Inicio</a>
      <a href="alumnos_insertar.php">Insertar Alumno</a>
      <a href="alumnos_listar.php" class="active">Listar Alumnos</a>
    </nav>

    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellidos</th>
        <th>Edad</th>
        <th>Fecha Nac.</th>
        <th>Acciones</th>
      </tr>

      <?php if (empty($alumnos)): ?>
        <tr><td colspan="6" style="text-align:center;">No hay alumnos registrados.</td></tr>
      <?php else: ?>
        <?php foreach ($alumnos as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['id_alumno']) ?></td>
            <td><?= htmlspecialchars($a['nombre']) ?></td>
            <td><?= htmlspecialchars($a['apellidos']) ?></td>
            <td><?= $a['edad'] !== null ? htmlspecialchars($a['edad']) : '' ?></td>
            <td><?= $a['fecha_nacimiento'] !== null ? htmlspecialchars($a['fecha_nacimiento']) : '' ?></td>
            <td class="actions">
              <a class="edit" href="alumnos_editar.php?id=<?= urlencode($a['id_alumno']) ?>">Editar</a>
              <a class="delete" href="alumnos_eliminar.php?id=<?= urlencode($a['id_alumno']) ?>" onclick="return confirm('¿Eliminar alumno <?= addslashes($a['nombre'] . ' ' . $a['apellidos']) ?>?')">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </table>

  </div>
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