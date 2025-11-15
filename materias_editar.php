<?php include("conexion_m.php"); ?>

<?php
$id = $_GET['id'];
$resultado = $conexion->query("SELECT * FROM materias WHERE id_materia='$id'");
$materia = $resultado->fetch_assoc();

if (isset($_POST['actualizar'])) {
  $nombre = $_POST['nombre_materia'];
  $descripcion = $_POST['descripcion'];
  $horas = $_POST['horas_dia'];

  $sql = $conexion->prepare("UPDATE materias SET nombre_materia=?, descripcion=?, horas_dia=? WHERE id_materia=?");
  $sql->bind_param("ssis", $nombre, $descripcion, $horas, $id);
  $sql->execute();

  header("Location: materias_listar.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Materia</title>
</head>
<body>
  <h2>Editar Materia</h2>
  <form method="post">
    <label>Nombre:</label>
    <input type="text" name="nombre_materia" value="<?= $materia['nombre_materia'] ?>"><br>
    <label>Descripción:</label>
    <textarea name="descripcion"><?= $materia['descripcion'] ?></textarea><br>
    <label>Horas por día:</label>
    <input type="number" name="horas_dia" value="<?= $materia['horas_dia'] ?>"><br><br>
    <input type="submit" name="actualizar" value="Actualizar">
    <a href="materias_listar.php">Regresar</a>
  </form>
</body>
</html>
