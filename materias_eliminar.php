<?php
include("conexion_m.php");
$id = $_GET['id'];
$conexion->query("DELETE FROM materias WHERE id_materia='$id'");
header("Location: materias_listar.php");
?>
