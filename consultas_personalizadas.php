<?php
include("conexion.php");

$periodo = isset($_GET['periodo']) ? $_GET['periodo'] : '';
$materia = isset($_GET['materia']) ? $_GET['materia'] : '';

$sql = "SELECT nombre_alumno, AVG(calificacion) AS promedio, periodo, materia 
        FROM calificaciones WHERE 1=1";

if ($periodo != '') {
  $sql .= " AND periodo = '$periodo'";
}
if ($materia != '') {
  $sql .= " AND materia LIKE '%$materia%'";
}

$sql .= " GROUP BY nombre_alumno, periodo, materia ORDER BY nombre_alumno";

$result = $conn->query($sql);

$periodos = $conn->query("SELECT DISTINCT periodo FROM calificaciones ORDER BY periodo ASC");
$materias = $conn->query("SELECT DISTINCT materia FROM calificaciones ORDER BY materia ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Consultas Personalizadas</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="alumnos_listar.php">Alumnos</a>
      <a href="docentes_listar.php">Docentes</a>
      <a href="calificaciones_listar.php">Calificaciones</a>
      <a href="consultas_personalizadas.php" class="active">Consultas</a>
    </nav>
  </header>

  <main class="contenido">
    <h2>📊 Consultas </h2>
  

    <form method="get" class="formulario" style="max-width:600px;">
      <label>Seleccionar periodo:</label>
      <select name="periodo">
        <option value="">-- Todos --</option>
        <?php while ($p = $periodos->fetch_assoc()) { ?>
          <option value="<?= $p['periodo'] ?>" <?= ($periodo == $p['periodo']) ? 'selected' : '' ?>>
            <?= $p['periodo'] ?>
          </option>
        <?php } ?>
      </select>

      <label>Filtrar por materia:</label>
      <select name="materia">
        <option value="">-- Todas --</option>
        <?php while ($m = $materias->fetch_assoc()) { ?>
          <option value="<?= $m['materia'] ?>" <?= ($materia == $m['materia']) ? 'selected' : '' ?>>
            <?= $m['materia'] ?>
          </option>
        <?php } ?>
      </select>

      <input type="submit" value="Filtrar" class="btn btn-list">
      <a href="consultas_personalizadas.php" class="btn btn-delete">Limpiar filtros</a>
    </form>

    <hr>

    <table>
      <tr>
        <th>Nombre del Alumno</th>
        <th>Materia</th>
        <th>Periodo</th>
        <th>Promedio</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['nombre_alumno']}</td>
                  <td>{$row['materia']}</td>
                  <td>{$row['periodo']}</td>
                  <td><b>" . number_format($row['promedio'], 2) . "</b></td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='4' style='text-align:center;'>No se encontraron resultados</td></tr>";
      }
      ?>
    </table>

    <br>
    <a href="index.php" class="btn btn-list">🏠 Regresar al inicio</a>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>
