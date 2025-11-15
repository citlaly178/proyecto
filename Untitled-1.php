label for="matricula">Matrícula:</label>
    <input type="text" id="matricula" name="matricula" required>

    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="apellidos">Apellidos:</label>
    <input type="text" id="apellidos" name="apellidos" required>

    <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento">

    <label for="email">Email:</label>
    <input type="email" id="email" name="email">

    <label for="telefono">Teléfono:</label>
    <input type="text" id="telefono" name="telefono">

    <button type="submit">Guardar Alumno</button>
</form>



</style>
</head>
<body>
  <h3>Insertar Alumno</h3>
  <form action="mostrar_alumnos.php" method="post">
    <table>
      <tr>
        <td><label for="nombre">Nombre:</label></td>
        <td><input type="text" name="nombre" id="nombre" required></td>
      </tr>
      <tr>
        <td><label for="apellidos">Apellidos:</label></td>
        <td><input type="text" name="apellidos" id="apellidos" required></td>
      </tr>
      <tr>
        <td><label for="edad">Edad:</label></td>
        <td><input type="number" name="edad" id="edad" required></td>
      </tr>
      <tr>
        <td><label for="fecha_nacimiento">Fecha de nacimiento:</label></td>
        <td><input type="date" name="fecha_nacimiento" id="fecha_nacimiento" required></td>
      </tr>
      <tr>
        <td><label for="id_alumno">ID Alumno:</label></td>
        <td><input type="text" name="id_alumno" id="id_alumno" required></td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;">
          <input type="submit" value="Guardar">
          <a href="cita.html">Regresar</a>
        </td>
      </tr>
    </table>
  </form>
</body>
</html>


<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Insertar Alumno</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #ee17e7;
      padding: 40px;
      text-align: center;
    }

    h3 {
      color: #333;
    }

    form {
      background-color: #bd58f4;
      padding: 20px 30px;
      border: 1px solid #ccc;
      border-radius: 8px;
      display: inline-block;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    td {
      padding: 8px;
      text-align: left;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"] {
      padding: 8px;
      width: 200px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    input[type="submit"] {
      padding: 8px 15px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color: #45a049;
    }

    a {
      margin-left: 10px;
      color: #007BFF;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  <!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Insertar Alumno</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<fieldset>
  <legend>Insertar Alumno</legend>
  <form method="post" action="php/crud_insertar.php">
    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Edad:</label>
    <input type="number" name="edad" required>

    <label>Teléfono:</label>
    <input type="tel" name="telefono" pattern="\d{10}" maxlength="10" required placeholder="Ej. 1234567890">

    <input type="submit" name="enviar" value="Guardar">
    <a href="index.html">🏠 Regresar</a>
  </form>
</fieldset>
</body>
</html>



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

    <form method="get" class="formulario" style="max-width:600px;">
      <label>periodo:</label>
      <select name="periodo">
        <option value=""> Todos </option>
        <?php while ($p = $periodos->fetch_assoc()) { ?>
          <option value="<?= $p['periodo'] ?>" <?= ($periodo == $p['periodo']) ? 'selected' : '' ?>>
            <?= $p['periodo'] ?>
          </option>
        <?php } ?>
      </select>

      <label> materia:</label>
      <select name="materia">
        <option value="">Todas </option>
        <?php while ($m = $materias->fetch_assoc()) { ?>
          <option value="<?= $m['materia'] ?>" <?= ($materia == $m['materia']) ? 'selected' : '' ?>>
            <?= $m['materia'] ?>
          </option>
        <?php } ?>
      </select>

      <input type="submit" value="Filtrar" class="btn btn-list">
      <a href="consultas_personalizadas.php" class="btn btn-delete">Limpiar </a>
    </form>

    <hr>

    <table>
      <tr>
        <th>Nombre del Alumno</th>
        <th>ID</th>
        <th>nombre</th>
        <th>apellidos</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['id_alumno']}</td>
                  <td>{$row['nombre']}</td>
                  <td>{$row['apellidos']}</td>
                  <td><b>" . number_format($row['promedio'], 2) . "</b></td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='4' style='text-align:center;'>No se encontraron resultados</td></tr>";
      }
      ?>
    </table>

    <br>
    <a href="index.php" class="btn btn-list">Regresar al inicio</a>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>
