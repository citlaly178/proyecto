<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Insertar Alumno</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <div class="header"><h1>Insertar Alumno</h1></div>
  <div class="container">
    <nav>
      <a href="index.php">Inicio</a>
      <a href="alumnos_insertar.php" class="active">Insertar Alumno</a>
    </nav>

    <form action="alumnos_insertar_proceso.php" method="post">
      <div class="form-row">
        <div style="flex:1; min-width:200px;">
          <label for="id_alumno">ID Alumno</label>
          <input type="text" name="id_alumno" id="id_alumno" required>
        </div>
        <div style="flex:1; min-width:200px;">
          <label for="nombre">Nombre</label>
          <input type="text" name="nombre" id="nombre" required>
        </div>
        <div style="flex:1; min-width:200px;">
          <label for="apellidos">Apellidos</label>
          <input type="text" name="apellidos" id="apellidos" required>
        </div>
      </div>

      <div class="form-row" style="margin-top:12px;">
        <div style="flex:0 0 120px;">
          <label for="edad">Edad</label>
          <input type="number" name="edad" id="edad" min="0">
        </div>
        <div style="flex:1; min-width:200px;">
          <label for="fecha_nacimiento">Fecha de nacimiento</label>
          <input type="date" name="fecha_nacimiento" id="fecha_nacimiento">
        </div>
      </div>

      <div style="margin-top:14px;">
        <input type="submit" class="btn-primary" value="Guardar">
        <a href="alumnos_listar.php" style="margin-left:8px;">Ver lista</a>
      </div>
    </form>
  </div>
</body>
</html>
